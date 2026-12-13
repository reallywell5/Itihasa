@extends('errors.layout')

@section('code', '403')
@section('eyebrow', 'Akses Terbatas')
@section('title', 'Akses Tidak Diizinkan')

@section('message')
    @if(isset($exception) && $exception->getMessage())
        {{ $exception->getMessage() }}
    @else
        Maaf, akun Anda tidak memiliki izin untuk mengakses halaman atau fitur ini.
    @endif
@endsection
