@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('subtitle', 'Token keamanan formulir sudah tidak berlaku karena halaman dibuka terlalu lama atau akun baru saja keluar.')
@section('icon', 'bi-clock-history')
@section('accent', '#d97706')
@section('accent-dark', '#b45309')
@section('accent-soft', 'rgba(217, 119, 6, 0.12)')

@section('message', 'Silakan muat ulang halaman untuk mendapatkan sesi baru lalu ulangi tindakan Anda.')

@section('extra-actions')
    <button type="button" onclick="window.location.reload()" class="btn-err-secondary">
        <i class="bi bi-arrow-clockwise"></i> Muat Ulang
    </button>
@endsection
