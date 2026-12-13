<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function show($id)
    {
        $transaction = Transaction::with([
            'booking.museum',
            'booking.user',
        ])->findOrFail($id);

        // Hanya user pemilik booking yang bisa akses
        if ($transaction->booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.transaction.show', compact('transaction'));
    }

    public function ticket($id)
    {
        $transaction = Transaction::with([
            'booking.museum',
            'booking.user',
            'booking.review',
        ])->findOrFail($id);

        // Hanya user pemilik booking yang bisa akses
        if ($transaction->booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Hanya transaksi yang sudah paid yang bisa akses QR Code
        if ($transaction->payment_status !== 'paid') {
            return redirect()
                ->route('user.payment.show3', $transaction->id)
                ->with('error', 'Tiket hanya tersedia setelah pembayaran berhasil.');
        }

        return view('user.transaction.show2', compact('transaction'));
    }
}
