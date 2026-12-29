@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Kedaluwarsa')
@section('subtitle', 'Sesi Halaman Kedaluwarsa')
@section('heading', 'Token keamanan formulir sudah tidak berlaku')
@section('message', 'Halaman dibiarkan terbuka terlalu lama sehingga token CSRF berakhir. Muat ulang halaman sebelum mengirim ulang formulir.')
@section('hint', 'Klik tombol Muat Ulang untuk langsung mendapatkan token sesi terbaru.')
@section('pill', 'Muat ulang untuk memperbarui sesi')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>
@endsection

@section('status_list')
<button type="button" data-tip="Token CSRF pada halaman lama sudah habis masa berlakunya."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Token Keamanan</span>
    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-semibold">Kedaluwarsa</span>
</button>
<button type="button" data-tip="Data tidak diproses demi mencegah pengiriman ganda atau tidak sah."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Perlindungan Form</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Aktif</span>
</button>
<button type="button" data-tip="Cukup klik Muat Ulang untuk melanjutkan."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Pembaruan Sesi</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Siap</span>
</button>
@endsection
