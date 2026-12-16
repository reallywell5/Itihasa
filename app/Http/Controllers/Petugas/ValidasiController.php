<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ValidasiController extends Controller
{
    public function index(Request $request)
    {
        $transaction = null;
        $matchingTransactions = collect();
        $crossMuseumError = null;
        $staffMuseumId = auth()->user()->museum_id;

        if ($request->filled('invoice_code')) {
            $keyword = trim((string) $request->invoice_code);

            $baseQuery = Transaction::with(['booking.user', 'booking.museum'])
                ->when($staffMuseumId, function ($q) use ($staffMuseumId) {
                    $q->whereHas('booking', fn ($bq) => $bq->where('museum_id', $staffMuseumId));
                });

            // 1. Prioritaskan kecocokan persis
            $exact = (clone $baseQuery)->where('invoice_code', $keyword)->first();

            if ($exact) {
                $transaction = $exact;
            } else {
                // 2. Pencarian parsial (beberapa karakter awal, tengah, atau akhir kode)
                $matchingTransactions = (clone $baseQuery)
                    ->where('invoice_code', 'like', "%{$keyword}%")
                    ->latest()
                    ->limit(8)
                    ->get();

                $transaction = $matchingTransactions->first();
            }

            // 3. Jika tidak ketemu di museum petugas, cek apakah milik museum lain
            if (! $transaction && $staffMuseumId) {
                $otherMuseumTx = Transaction::with(['booking.museum'])
                    ->where('invoice_code', $keyword)
                    ->first();

                if ($otherMuseumTx && $otherMuseumTx->booking?->museum_id !== $staffMuseumId) {
                    $crossMuseumError = 'Tiket dengan kode tersebut terdaftar untuk museum lain dan tidak dapat diakses atau divalidasi di loket ini.';
                }
            }
        }

        return view('petugas.validasi', compact('transaction', 'matchingTransactions', 'staffMuseumId', 'crossMuseumError'));
    }
}
