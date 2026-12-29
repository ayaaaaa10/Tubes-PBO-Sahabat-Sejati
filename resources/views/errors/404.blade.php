@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman Tidak Ditemukan')
@section('subtitle', 'Halaman Tidak Ditemukan')
@section('heading', 'Rute atau data yang diminta tidak tersedia')
@section('message', 'Alamat URL mungkin salah ketik, data pasien/transaksi sudah dihapus, atau halaman telah dipindahkan.')
@section('hint', 'Periksa kembali URL atau pilih menu portal pada daftar Navigasi Cepat di bawah.')
@section('pill', 'Periksa URL atau pilih menu portal')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
</svg>
@endsection

@section('status_list')
<button type="button" data-tip="Alamat URL yang diminta tidak terdaftar pada router aplikasi klinik."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Rute URL</span>
    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-semibold">Tidak Ditemukan</span>
</button>
<button type="button" data-tip="Server aplikasi klinik berjalan normal dan siap melayani permintaan lain."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Server Klinik</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Aktif</span>
</button>
<button type="button" data-tip="Gunakan Navigasi Cepat di bawah untuk langsung menuju halaman yang valid."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Navigasi Portal</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Tersedia</span>
</button>
@endsection
