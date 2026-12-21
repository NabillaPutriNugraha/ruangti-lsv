<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['facility', 'verifier'])
            ->where('user_id', $request->user()->id)
            ->latest('waktu_mulai')
            ->paginate(10);

        return view('mahasiswa.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        $facilities = Facility::where('status', 'aktif')->orderBy('nama')->get();
        $selectedFacilityId = $request->integer('facility_id') ?: null;
        $selectedDate = $request->query('tanggal');

        return view('mahasiswa.bookings.create', compact('facilities', 'selectedFacilityId', 'selectedDate'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBooking($request);

        $facility = Facility::findOrFail($validated['facility_id']);
        if ($facility->status !== 'aktif') {
            return back()->withInput()->withErrors([
                'facility_id' => 'Ruangan sedang nonaktif dan tidak dapat dipinjam.',
            ]);
        }

        if (self::hasConflict(
            facilityId: (int) $validated['facility_id'],
            startAt: $validated['waktu_mulai'],
            endAt: $validated['waktu_selesai'],
        )) {
            return back()->withInput()->withErrors([
                'waktu_mulai' => 'Jadwal bentrok dengan peminjaman yang sudah disetujui pada ruangan ini.',
            ]);
        }

        $suratPath = null;
        if ($request->hasFile('surat')) {
            $suratPath = $request->file('surat')->store('bookings/surat', 'local');
        }

        Booking::create([
            'user_id' => $request->user()->id,
            'facility_id' => $validated['facility_id'],
            'jenis' => $validated['jenis'],
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'surat_path' => $suratPath,
            'status' => Booking::STATUS_DIAJUKAN,
        ]);

        return redirect()
            ->route('mahasiswa.bookings.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function edit(Request $request, Booking $booking): View
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status !== Booking::STATUS_DIAJUKAN) {
            abort(403, 'Hanya pengajuan berstatus diajukan yang dapat diubah.');
        }

        $facilities = Facility::where('status', 'aktif')->orderBy('nama')->get();

        return view('mahasiswa.bookings.edit', compact('booking', 'facilities'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status !== Booking::STATUS_DIAJUKAN) {
            return back()->withErrors([
                'status' => 'Pengajuan yang sudah diproses tidak dapat diubah.',
            ]);
        }

        $validated = $this->validateBooking($request, isUpdate: true, existingBooking: $booking);

        if (self::hasConflict(
            facilityId: (int) $validated['facility_id'],
            startAt: $validated['waktu_mulai'],
            endAt: $validated['waktu_selesai'],
            ignoreBookingId: $booking->id,
        )) {
            return back()->withInput()->withErrors([
                'waktu_mulai' => 'Jadwal bentrok dengan peminjaman yang sudah disetujui pada ruangan ini.',
            ]);
        }

        $suratPath = $booking->surat_path;
        if ($request->hasFile('surat')) {
            if ($suratPath && Storage::disk('local')->exists($suratPath)) {
                Storage::disk('local')->delete($suratPath);
            }
            $suratPath = $request->file('surat')->store('bookings/surat', 'local');
        }

        $booking->update([
            'facility_id' => $validated['facility_id'],
            'jenis' => $validated['jenis'],
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'surat_path' => $suratPath,
        ]);

        return redirect()
            ->route('mahasiswa.bookings.index')
            ->with('success', 'Pengajuan peminjaman berhasil diperbarui.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status !== Booking::STATUS_DIAJUKAN) {
            return back()->withErrors([
                'status' => 'Hanya pengajuan berstatus diajukan yang dapat dihapus.',
            ]);
        }

        if ($booking->surat_path && Storage::disk('local')->exists($booking->surat_path)) {
            Storage::disk('local')->delete($booking->surat_path);
        }

        $booking->delete();

        return redirect()
            ->route('mahasiswa.bookings.index')
            ->with('success', 'Pengajuan peminjaman berhasil dihapus.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status !== Booking::STATUS_DIAJUKAN) {
            return back()->withErrors([
                'status' => 'Hanya pengajuan berstatus diajukan yang dapat dibatalkan.',
            ]);
        }

        $booking->update([
            'status' => Booking::STATUS_DIBATALKAN,
        ]);

        return redirect()
            ->route('mahasiswa.bookings.index')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    private function validateBooking(Request $request, bool $isUpdate = false, ?Booking $existingBooking = null): array
    {
        $requiresPdf = $request->input('jenis') === 'acara'
            && (! $isUpdate || ! $existingBooking?->surat_path);

        return $request->validate([
            'facility_id' => ['required', 'integer', Rule::exists('facilities', 'id')],
            'jenis' => ['required', Rule::in(['kelas', 'acara'])],
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['required', 'date', 'after:waktu_mulai'],
            'jumlah_peserta' => ['required', 'integer', 'min:1'],
            'surat' => [
                $requiresPdf ? 'required' : 'nullable',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:2048',
            ],
        ]);
    }

    public static function hasConflict(
        int $facilityId,
        string $startAt,
        string $endAt,
        ?int $ignoreBookingId = null,
        bool $lock = false,
    ): bool {
        return Booking::query()
            ->where('facility_id', $facilityId)
            ->where('status', Booking::STATUS_DISETUJUI)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where('waktu_mulai', '<', $endAt)
            ->where('waktu_selesai', '>', $startAt)
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->exists();
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak berhak mengakses pengajuan ini.');
        }
    }
}
