@extends('errors.layout')

@section('code', '500')
@section('title', 'Kesalahan Server Internal')
@section('subtitle', 'Maaf, terjadi gangguan tak terduga saat memproses permintaan Anda.')
@section('icon', 'bi-exclamation-octagon-fill')
@section('accent', '#dc2626')
@section('accent-dark', '#991b1b')
@section('accent-soft', 'rgba(220, 38, 38, 0.12)')

@section('message', 'Silakan muat ulang halaman beberapa saat lagi atau hubungi Administrator sistem jika kendala berlanjut.')

@section('extra-actions')
    <button type="button" onclick="window.location.reload()" class="btn-err-secondary">
        <i class="bi bi-arrow-clockwise"></i> Coba Lagi
    </button>
@endsection
