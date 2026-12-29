<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * FR-03: Kelola ruangan (CRUD) oleh admin_prodi.
 * Ruangan yang sudah punya riwayat pengajuan tidak dihapus, melainkan dinonaktifkan.
 *
 * View dibuat Nabilla: admin/facilities/index, create, edit.
 */
class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([Facility::STATUS_AKTIF, Facility::STATUS_NONAKTIF])],
        ]);

        $facilities = Facility::query()
            ->where('prodi_id', $request->user()->prodi_id)
            ->withCount('bookings')
            ->when($request->filled('search'), function ($q) use ($request) {
                $keyword = '%'.$request->input('search').'%';
                $q->where(fn ($w) => $w->where('nama', 'like', $keyword)->orWhere('lokasi', 'like', $keyword));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Facility::create($request->validated() + [
            'prodi_id' => $request->user()->prodi_id,
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        $this->ensureSameProdi($request, $facility);

        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->ensureSameProdi($request, $facility);

        $facility->update($request->validated());

        return redirect()->route('admin.facilities.index')->with('success', 'Data ruangan berhasil diperbarui.');
    }

    /** Tombol "Nonaktifkan" / "Aktifkan Kembali" di tabel Kelola Ruangan. */
    public function toggleStatus(Request $request, Facility $facility): RedirectResponse
    {
        $this->ensureSameProdi($request, $facility);

        $data = $request->validate([
            'status' => ['required', Rule::in([Facility::STATUS_AKTIF, Facility::STATUS_NONAKTIF])],
        ]);

        $facility->update(['status' => $data['status']]);

        $pesan = $data['status'] === Facility::STATUS_AKTIF
            ? "Ruangan \"{$facility->nama}\" diaktifkan kembali."
            : "Ruangan \"{$facility->nama}\" dinonaktifkan.";

        return redirect()->route('admin.facilities.index')->with('success', $pesan);
    }

    public function destroy(Request $request, Facility $facility): RedirectResponse
    {
        $this->ensureSameProdi($request, $facility);

        if ($facility->bookings()->exists()) {
            $facility->update(['status' => Facility::STATUS_NONAKTIF]);

            return redirect()->route('admin.facilities.index')
                ->with('success', "Ruangan \"{$facility->nama}\" memiliki riwayat peminjaman sehingga tidak dihapus, melainkan dinonaktifkan.");
        }

        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    private function ensureSameProdi(Request $request, Facility $facility): void
    {
        if ((int) $facility->prodi_id !== (int) $request->user()->prodi_id) {
            abort(403, 'Anda tidak memiliki akses ke data ruangan program studi lain.');
        }
    }
}
