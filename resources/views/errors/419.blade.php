@extends('errors.layout')

@section('code', '419')
@section('eyebrow', 'Sesi Kedaluwarsa')
@section('title', 'Halaman & Sesi Telah Berakhir')
@section('message', 'Demi keamanan akun Anda, formulir atau sesi ini telah kedaluwarsa karena terlalu lama tidak ada aktivitas. Silakan masuk kembali atau kembali ke beranda untuk melanjutkan.')

@section('primary_action')
    <a href="{{ url('/login') }}"
       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs font-semibold tracking-wide transition shadow-sm">
        <span>Masuk Kembali</span>
    </a>
@endsection
