<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * FR-04: Lihat daftar & detail ruangan (sisi mahasiswa).
 * FR-05: Cek ketersediaan ruangan per tanggal (jadwal berstatus disetujui).
 *
 * View dibuat Reni: mahasiswa/facilities/index, mahasiswa/facilities/show,
 * dan mahasiswa/bookings/availability.
 */
class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $prodiId = (int) $request->user()->prodi_id;

        $facilities = Facility::query()
            ->where('prodi_id', $prodiId)
            ->when($request->filled('search'), function ($q) use ($request) {
                $keyword = '%'.$request->input('search').'%';
                $q->where(fn ($w) => $w->where('nama', 'like', $keyword)->orWhere('lokasi', 'like', $keyword));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->get();

        return view('mahasiswa.facilities.index', compact('facilities'));
    }

    public function show(Request $request, Facility $facility): View
    {
        if ((int) $facility->prodi_id !== (int) $request->user()->prodi_id) {
            abort(403, 'Anda tidak memiliki akses ke ruangan program studi lain.');
        }

        return view('mahasiswa.facilities.show', compact('facility'));
    }

    /**
     * FR-05: daftar jadwal terpakai pada tanggal terpilih.
     * Rumus irisan sama dengan rumus bentrok: mulai < akhir_hari DAN selesai > awal_hari.
     */
    public function availability(Request $request): View
    {
        $prodiId = (int) $request->user()->prodi_id;

        if ($request->filled('facility_id') && is_numeric($request->input('facility_id'))) {
            $requestedFacility = Facility::find((int) $request->input('facility_id'));
            if ($requestedFacility && (int) $requestedFacility->prodi_id !== $prodiId) {
                abort(403, 'Anda tidak memiliki akses ke ruangan program studi lain.');
            }
        }

        $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
        ]);

        $tanggal = $request->filled('tanggal')
            ? Carbon::createFromFormat('Y-m-d', $request->input('tanggal'))->startOfDay()
            : Carbon::today();
        $awal = $tanggal->copy()->startOfDay();
        $akhir = $awal->copy()->addDay();

        $facilities = Facility::aktif()
            ->where('prodi_id', $prodiId)
            ->orderBy('nama')
            ->get(['id', 'nama', 'lokasi']);

        $schedules = Booking::query()
            ->with('facility:id,nama,lokasi')
            ->where('prodi_id', $prodiId)
            ->where('status', Booking::STATUS_DISETUJUI)
            ->where('waktu_mulai', '<', $akhir)
            ->where('waktu_selesai', '>', $awal)
            ->when($request->filled('facility_id'), fn ($q) => $q->where('facility_id', (int) $request->input('facility_id')))
            ->orderBy('waktu_mulai')
            ->get()
            // Sesuaikan nama field dengan yang dipakai view availability.
            ->map(fn (Booking $b) => (object) [
                'facility' => $b->facility,
                'jam_mulai' => $b->waktu_mulai->format('H:i'),
                'jam_selesai' => $b->waktu_selesai->format('H:i'),
                'jenis_kegiatan' => $b->jenis,
                'keperluan' => $b->nama_kegiatan,
                'status' => $b->status,
            ]);

        return view('mahasiswa.bookings.availability', compact('facilities', 'schedules', 'tanggal'));
    }
}
