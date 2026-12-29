@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('badge', 'Pembatasan Peran (RBAC)')
@section('heading', 'Anda tidak memiliki izin mengakses halaman ini')
@section('message', 'Halaman ini hanya dapat dibuka oleh peran staf tertentu (Admin, Dokter, Kasir, atau Resepsionis). Silakan kembali ke portal sesuai akun Anda atau masuk menggunakan akun yang berwenang.')
