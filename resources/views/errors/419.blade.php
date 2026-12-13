@extends('errors.layout')

@section('code', '419')
@section('eyebrow', 'Sesi Kedaluwarsa')
@section('title', 'Halaman & Sesi Telah Berakhir')
@section('message', 'Demi keamanan akun Anda, formulir ini telah kedaluwarsa karena terlalu lama tidak ada aktivitas. Silakan muat ulang halaman dan coba lagi.')

@section('primary_action')
    <button type="button"
            onclick="window.location.reload()"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs font-semibold tracking-wide transition shadow-sm">
        <span>Muat Ulang Halaman</span>
    </button>
@endsection
