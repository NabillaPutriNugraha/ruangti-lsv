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
            ->where('prodi_id', $request->user()->prodi_id)
            ->latest('waktu_mulai')
            ->paginate(10);

        return view('mahasiswa.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        $facilities = Facility::where('prodi_id', $request->user()->prodi_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        $selectedFacilityId = $request->integer('facility_id') ?: null;
        $selectedDate = $request->query('tanggal');

        return view('mahasiswa.bookings.create', compact('facilities', 'selectedFacilityId', 'selectedDate'));
    }

    public function store(Request $request): RedirectResponse
    {
        $prodiId = (int) $request->user()->prodi_id;
        $validated = $this->validateBooking($request);

        $facility = Facility::where('prodi_id', $prodiId)->findOrFail($validated['facility_id']);
        if ($facility->status !== 'aktif') {
            return back()->withInput()->withErrors([
                'facility_id' => 'Ruangan sedang nonaktif dan tidak dapat dipinjam.',
            ]);
        }

        if (self::hasConflict(
            facilityId: (int) $validated['facility_id'],
            startAt: $validated['waktu_mulai'],
            endAt: $validated['waktu_selesai'],
            prodiId: $prodiId,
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
            'prodi_id' => $prodiId,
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

        $facilities = Facility::where('prodi_id', $request->user()->prodi_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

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

        $prodiId = (int) $request->user()->prodi_id;
        $validated = $this->validateBooking($request, isUpdate: true, existingBooking: $booking);

        if (self::hasConflict(
            facilityId: (int) $validated['facility_id'],
            startAt: $validated['waktu_mulai'],
            endAt: $validated['waktu_selesai'],
            ignoreBookingId: $booking->id,
            prodiId: $prodiId,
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

        if (! in_array($booking->status, [Booking::STATUS_DIAJUKAN, Booking::STATUS_DISETUJUI], true)) {
            return back()->withErrors([
                'status' => 'Hanya pengajuan berstatus diajukan atau disetujui yang dapat dibatalkan.',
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
        $prodiId = (int) $request->user()->prodi_id;
        $requiresPdf = $request->input('jenis') === 'acara'
            && (! $isUpdate || ! $existingBooking?->surat_path);

        return $request->validate([
            'facility_id' => [
                'required',
                'integer',
                Rule::exists('facilities', 'id')->where('prodi_id', $prodiId),
            ],
            'jenis' => ['required', Rule::in(['kelas', 'acara'])],
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date', 'after_or_equal:now'],
            'waktu_selesai' => ['required', 'date', 'after:waktu_mulai'],
            'jumlah_peserta' => [
                'required',
                'integer',
                'min:1',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $prodiId): void {
                    $facilityId = $request->input('facility_id');
                    if (! $facilityId || ! is_numeric($value)) {
                        return;
                    }

                    $facility = Facility::where('prodi_id', $prodiId)->find((int) $facilityId);
                    if ($facility && (int) $value > (int) $facility->kapasitas) {
                        $fail("Jumlah peserta melebihi kapasitas ruangan (maksimal {$facility->kapasitas} orang).");
                    }
                },
            ],
            'surat' => [
                $requiresPdf ? 'required' : 'nullable',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:2048',
            ],
        ], [
            'facility_id.required' => 'Ruangan wajib dipilih.',
            'facility_id.exists' => 'Ruangan yang dipilih tidak ditemukan pada program studi Anda.',
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
            'jenis.in' => 'Jenis kegiatan harus berupa kelas atau acara.',
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama kegiatan maksimal 150 karakter.',
            'waktu_mulai.required' => 'Waktu mulai peminjaman wajib diisi.',
            'waktu_mulai.date' => 'Format waktu mulai tidak valid.',
            'waktu_mulai.after_or_equal' => 'Waktu mulai peminjaman tidak boleh di masa lampau.',
            'waktu_selesai.required' => 'Waktu selesai peminjaman wajib diisi.',
            'waktu_selesai.date' => 'Format waktu selesai tidak valid.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
            'jumlah_peserta.required' => 'Jumlah peserta wajib diisi.',
            'jumlah_peserta.integer' => 'Jumlah peserta harus berupa angka.',
            'jumlah_peserta.min' => 'Jumlah peserta minimal 1 orang.',
            'surat.required' => 'Surat permohonan (PDF) wajib diunggah untuk kegiatan jenis Acara.',
            'surat.file' => 'Berkas surat yang diunggah tidak valid.',
            'surat.mimes' => 'Berkas surat harus berupa file PDF yang valid.',
            'surat.mimetypes' => 'Berkas surat harus berupa file PDF yang valid.',
            'surat.max' => 'Ukuran file surat maksimal 2 MB.',
            'surat.uploaded' => 'Berkas surat gagal diunggah. Pastikan ukuran file maksimal 2 MB.',
        ]);
    }

    public static function hasConflict(
        int $facilityId,
        string $startAt,
        string $endAt,
        ?int $ignoreBookingId = null,
        bool $lock = false,
        ?int $prodiId = null,
    ): bool {
        return Booking::query()
            ->when($prodiId, fn ($q) => $q->where('prodi_id', $prodiId))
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
        if (
            (int) $booking->user_id !== (int) $request->user()->id
            || (int) $booking->prodi_id !== (int) $request->user()->prodi_id
        ) {
            abort(403, 'Anda tidak berhak mengakses pengajuan ini.');
        }
    }
}
