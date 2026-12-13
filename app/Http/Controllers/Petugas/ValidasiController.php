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
        $crossMuseumError = null;
        $staffMuseumId = auth()->user()->museum_id;

        if ($request->filled('invoice_code')) {
            $found = Transaction::with([
                'booking.user',
                'booking.museum',
            ])->where('invoice_code', trim((string) $request->invoice_code))->first();

            if ($found && $staffMuseumId && $found->booking?->museum_id !== $staffMuseumId) {
                $crossMuseumError = 'Tiket dengan kode tersebut terdaftar untuk museum lain dan tidak dapat diakses atau divalidasi di loket ini.';
            } else {
                $transaction = $found;
            }
        }

        return view('petugas.validasi', compact('transaction', 'staffMuseumId', 'crossMuseumError'));
    }
}
