@extends('errors.layout')

@section('code', '401')
@section('eyebrow', 'Autentikasi Diperlukan')
@section('title', 'Anda Belum Masuk Akun')
@section('message', 'Halaman ini memerlukan autentikasi akun Itihasa. Silakan masuk terlebih dahulu untuk melanjutkan akses.')

@section('primary_action')
    <a href="{{ url('/login') }}"
       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-[#8C3B2B] hover:bg-[#732F21] text-white text-xs font-semibold tracking-wide transition shadow-sm">
        <span>Masuk ke Akun</span>
    </a>
@endsection
