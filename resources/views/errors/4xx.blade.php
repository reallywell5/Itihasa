@extends('errors.layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '400')
@section('eyebrow', 'Permintaan Tidak Dapat Diproses')
@section('title', 'Terjadi Kesalahan Permintaan')
@section('message')
    @if(isset($exception) && $exception->getMessage())
        {{ $exception->getMessage() }}
    @else
        Permintaan Anda tidak dapat diproses oleh sistem. Periksa kembali tautan atau data yang Anda kirimkan.
    @endif
@endsection
