@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('subtitle', 'Anda tidak memiliki izin yang diperlukan untuk mengakses atau memproses sumber daya ini.')
@section('icon', 'bi-shield-lock-fill')
@section('accent', '#dc2626')
@section('accent-dark', '#991b1b')
@section('accent-soft', 'rgba(220, 38, 38, 0.12)')

@section('message', $exception->getMessage() ?: 'Hak akses Anda tidak mencukupi untuk tindakan ini. Silakan hubungi Administrator jika Anda memerlukan izin tambahan.')
