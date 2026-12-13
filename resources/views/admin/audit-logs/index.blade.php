@extends('layouts.app')

@section('title', 'Audit Log Aktivitas')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-purple-100 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Audit Log Aktivitas</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Rekam jejak aksi sensitif pengelolaan akun pengguna dan status kemitraan museum.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="action"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-600">
                <option value="">Semua Aksi</option>
                @foreach($actionLabels as $key => $label)
                    <option value="{{ $key }}" {{ request('action') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari aktor / deskripsi..."
                   class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-600">

            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold transition">
                Filter
            </button>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Aktor</th>
                        <th class="px-5 py-3.5">Aksi</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-800">{{ $log->actor_name ?? 'Sistem' }}</p>
                                <p class="text-[10px] uppercase tracking-wider text-purple-700 font-semibold">{{ $log->actor_role }}</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md bg-purple-50 text-purple-800 border border-purple-200 text-[10px] font-semibold">
                                    {{ $actionLabels[$log->action] ?? $log->action }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $log->description }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[11px] text-slate-400 whitespace-nowrap">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                Belum ada catatan audit aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
