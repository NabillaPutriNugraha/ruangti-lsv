<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingDocumentController extends Controller
{
    public function download(Request $request, Booking $booking): StreamedResponse
    {
        $user = $request->user();
        $isSameProdi = (int) $booking->prodi_id === (int) $user->prodi_id;
        $isOwner = (int) $booking->user_id === (int) $user->id;
        $isAdmin = in_array($user->role ?? null, ['admin_prodi', 'admin'], true);

        if (! $isSameProdi || (! $isOwner && ! $isAdmin)) {
            abort(403, 'Anda tidak berhak mengakses surat peminjaman ini.');
        }

        if (! $booking->surat_path || ! Storage::disk('local')->exists($booking->surat_path)) {
            abort(404, 'File surat tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $booking->surat_path,
            'surat-peminjaman-' . $booking->id . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
