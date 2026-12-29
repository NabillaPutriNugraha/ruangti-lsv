<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        $prodiId = (int) $request->user()->prodi_id;
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $facilityId = $request->query('facility_id');
        $tanggal = $request->query('tanggal');

        $bookings = Booking::with(['user', 'facility', 'verifier'])
            ->where('prodi_id', $prodiId)
            ->when($search !== '', function ($q) use ($search) {
                $keyword = '%' . $search . '%';
                $q->where(function ($w) use ($keyword) {
                    $w->where('nama_kegiatan', 'like', $keyword)
                        ->orWhereHas('user', function ($u) use ($keyword) {
                            $u->where('name', 'like', $keyword)
                                ->orWhere('nim_nip', 'like', $keyword);
                        });
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($facilityId, fn ($q) => $q->where('facility_id', (int) $facilityId))
            ->when($tanggal, fn ($q) => $q->whereDate('waktu_mulai', $tanggal))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $facilities = Facility::where('prodi_id', $prodiId)
            ->orderBy('nama')
            ->get(['id', 'nama', 'lokasi']);

        $statusTotals = Booking::query()
            ->where('prodi_id', $prodiId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'diajukan' => (int) ($statusTotals[Booking::STATUS_DIAJUKAN] ?? 0),
            'disetujui' => (int) ($statusTotals[Booking::STATUS_DISETUJUI] ?? 0),
            'ditolak' => (int) ($statusTotals[Booking::STATUS_DITOLAK] ?? 0),
            'selesai' => (int) ($statusTotals[Booking::STATUS_SELESAI] ?? 0),
        ];

        return view('admin.bookings.index', compact('bookings', 'facilities', 'counts', 'status'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureSameProdi($request, $booking);

        try {
            DB::transaction(function () use ($request, $booking) {
                $locked = Booking::query()
                    ->whereKey($booking->id)
                    ->where('prodi_id', $request->user()->prodi_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== Booking::STATUS_DIAJUKAN) {
                    throw new \RuntimeException('Hanya pengajuan berstatus diajukan yang dapat disetujui.');
                }

                $hasConflict = BookingController::hasConflict(
                    facilityId: (int) $locked->facility_id,
                    startAt: (string) $locked->waktu_mulai,
                    endAt: (string) $locked->waktu_selesai,
                    ignoreBookingId: (int) $locked->id,
                    lock: true,
                    prodiId: (int) $locked->prodi_id,
                );

                if ($hasConflict) {
                    throw new \RuntimeException('Jadwal bentrok dengan peminjaman yang sudah disetujui.');
                }

                $locked->update([
                    'status' => Booking::STATUS_DISETUJUI,
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                    'alasan_penolakan' => null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureSameProdi($request, $booking);

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        if ($booking->status !== Booking::STATUS_DIAJUKAN) {
            return back()->withErrors([
                'status' => 'Hanya pengajuan berstatus diajukan yang dapat ditolak.',
            ]);
        }

        $booking->update([
            'status' => Booking::STATUS_DITOLAK,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureSameProdi($request, $booking);

        if ($booking->status !== Booking::STATUS_DISETUJUI) {
            return back()->withErrors([
                'status' => 'Hanya peminjaman berstatus disetujui yang dapat ditandai selesai.',
            ]);
        }

        if ($booking->waktu_selesai && now()->lt($booking->waktu_selesai)) {
            return back()->withErrors([
                'status' => 'Pengajuan hanya dapat ditandai selesai setelah waktu peminjaman berakhir.',
            ]);
        }

        $booking->update([
            'status' => Booking::STATUS_SELESAI,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Peminjaman ditandai selesai.');
    }

    private function ensureSameProdi(Request $request, Booking $booking): void
    {
        if ((int) $booking->prodi_id !== (int) $request->user()->prodi_id) {
            abort(403, 'Anda tidak memiliki akses ke peminjaman program studi lain.');
        }
    }
}
