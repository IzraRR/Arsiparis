@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman Tidak Ditemukan')
@section('subtitle', 'Halaman atau dokumen yang Anda cari tidak tersedia, sudah dipindahkan, atau alamat URL keliru.')
@section('icon', 'bi-file-earmark-x-fill')
@section('accent', '#2563eb')
@section('accent-dark', '#1d4ed8')
@section('accent-soft', 'rgba(37, 99, 235, 0.12)')

@if(isset($exception) && $exception->getMessage())
    @section('message', $exception->getMessage())
@endif
