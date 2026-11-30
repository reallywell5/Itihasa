@extends('layouts.app')

@section('title', auth()->user()->isSuperAdmin() ? 'Transaksi Tiket' : 'Riwayat Transaksi')

@section('content')
<div class="max-w-7xl mx-auto space-y-4">

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center justify-between">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <p class="font-bold mb-1">Terjadi kesalahan validasi:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                {{ auth()->user()->isSuperAdmin() ? 'Transaksi Tiket' : 'Riwayat Transaksi' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ auth()->user()->isSuperAdmin() ? 'Daftar transaksi pembelian tiket di semua museum.' : 'Pantau riwayat pemesanan tiket pengunjung, status pembayaran, dan invoice transaksi untuk museum Anda.' }}
            </p>
            <div class="flex flex-wrap items-center gap-2 mt-2 text-xs">
                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">
                    Total Transaksi: {{ method_exists($transactions, 'total') ? $transactions->total() : $transactions->count() }}
                </span>
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold text-[11px]">
                    Lunas: {{ $totalPaidTransactions }}
                </span>
                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">
                    Total Nilai: Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            @if(!auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.transactions.rekap') }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition">
                    Rekap Kas Harian
                </a>
            @endif
        </div>
    </div>

    {{-- SEARCH & TABLE --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 py-3.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Daftar Transaksi Tiket
            </div>

            <form method="GET" class="flex items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kode invoice atau nama..."
                       class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-slate-800">
                @if(request('search'))
                    <a href="{{ route('transactions.index') }}" class="px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs text-slate-500 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Kode Invoice</th>
                        <th class="px-4 py-3">Pengunjung & Museum</th>
                        <th class="px-4 py-3 text-right">Total Bayar</th>
                        <th class="px-4 py-3">Waktu Pemesanan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($transactions as $transaction)
                        <tr class="hover:bg-slate-50/70 transition align-middle">
                            <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">
                                {{ $transaction->invoice_code ?? ('#TRX-' . $transaction->id) }}
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">
                                    {{ $transaction->booking->nama_penanggung_jawab ?? ($transaction->booking->user->name ?? 'Tamu') }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ $transaction->booking->museum->name ?? '-' }}
                                </p>
                                @if($transaction->gate_incident_tag || $transaction->gate_notes)
                                    <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200">
                                        <span>{{ $transaction->gate_incident_tag ?? 'Catatan Gate' }}</span>
                                    </div>
                                @endif
                                @if(($transaction->booking->is_rombongan ?? false) && ($transaction->scanned_pax > 0))
                                    <div class="mt-1 text-[10px] font-semibold text-emerald-700">
                                        {{ $transaction->scanned_pax }} / {{ $transaction->booking->jumlah_anggota }} Orang Masuk
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-slate-400 text-[11px] whitespace-nowrap">
                                {{ $transaction->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @php
                                    $badge = match($transaction->payment_status) {
                                        'paid' => 'bg-emerald-50 text-emerald-700',
                                        'pending' => 'bg-amber-50 text-amber-700',
                                        default => 'bg-red-50 text-red-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $badge }}">
                                    {{ $transaction->payment_status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                   class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-xs text-slate-400">
                                Belum ada data transaksi tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($transactions, 'links'))
            <div class="p-4 border-t border-slate-100">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
