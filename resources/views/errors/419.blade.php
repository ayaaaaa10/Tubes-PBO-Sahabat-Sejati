@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Kedaluwarsa')
@section('badge', 'Keamanan Formulir')
@section('heading', 'Sesi halaman telah berakhir')
@section('message', 'Halaman dibiarkan terbuka terlalu lama sehingga token keamanan formulir (CSRF) sudah tidak berlaku. Muat ulang halaman untuk memperbarui sesi sebelum mengirim data kembali.')

@section('interactive')
<div class="p-3.5 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-3">
    <span class="text-xs text-[#1E40AF] font-medium">Tip: Klik "Muat Ulang" di bawah untuk mendapatkan token sesi baru secara instan.</span>
    <button type="button" onclick="window.location.reload()" class="px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium cursor-pointer">
        Perbarui Sesi Sekarang
    </button>
</div>
@endsection
