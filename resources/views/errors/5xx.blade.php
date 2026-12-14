@extends('errors.layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '500')
@section('eyebrow', 'Gangguan Layanan')
@section('title', 'Layanan Sedang Mengalami Gangguan')
@section('message', 'Maaf, terjadi gangguan pada server saat memproses permintaan Anda. Silakan coba kembali beberapa saat lagi.')
