@extends('errors.layout')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')
@section('subtitle', 'Sistem mendeteksi terlalu banyak percobaan dalam waktu singkat.')
@section('icon', 'bi-speedometer2')
@section('accent', '#ea580c')
@section('accent-dark', '#c2410c')
@section('accent-soft', 'rgba(234, 88, 12, 0.12)')

@section('message', 'Mohon tunggu beberapa saat sebelum mencoba kembali.')
