@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('subtitle', 'Akses Ditolak (RBAC)')
@section('heading', 'Peran akun Anda tidak diizinkan membuka halaman ini')
@section('message', 'Halaman ini dibatasi khusus untuk peran staf tertentu (Admin, Dokter, Kasir, atau Resepsionis).')
@section('hint', 'Kembali ke portal sesuai peran Anda saat ini, atau keluar lalu masuk dengan akun yang berwenang.')
@section('pill', 'Hak akses dibatasi oleh sistem peran')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
</svg>
@endsection

@section('status_list')
<button type="button" data-tip="Middleware peran (RoleMiddleware) memblokir akses lintas peran demi keamanan data klinik."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Izin Peran (RBAC)</span>
    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-semibold">Dibatasi</span>
</button>
<button type="button" data-tip="Sesi login Anda masih aktif untuk portal peran Anda sendiri."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Sesi Akun</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Terautentikasi</span>
</button>
<button type="button" data-tip="Klik tombol biru di samping untuk langsung kembali ke portal peran Anda."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Portal Tujuan</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Siap Dibuka</span>
</button>
@endsection
