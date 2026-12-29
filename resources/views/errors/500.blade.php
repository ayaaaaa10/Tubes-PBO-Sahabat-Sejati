@extends('errors.layout')

@section('code', '500')
@section('title', 'Kesalahan Server Internal')
@section('subtitle', 'Kesalahan Server Internal')
@section('heading', 'Terjadi kendala saat memproses permintaan')
@section('message', 'Server mengalami kesalahan internal yang tidak terduga. Coba muat ulang atau salin detail error untuk dilaporkan ke Admin IT.')
@section('hint', 'Klik Salin Detail Error di bagian bawah kartu jika masalah terus berulang.')
@section('pill', 'Muat ulang atau laporkan detail teknis')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
</svg>
@endsection

@section('status_list')
<button type="button" data-tip="Terjadi pengecualian di sisi backend saat memproses rute ini."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Proses Server</span>
    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-semibold">Kendala</span>
</button>
<button type="button" data-tip="Halaman lain pada portal kemungkinan besar tetap dapat diakses."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Navigasi Portal</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Tersedia</span>
</button>
<button type="button" data-tip="Gunakan tombol Salin Detail Error di bawah untuk memudahkan pelacakan."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Log Pelaporan</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Siap Disalin</span>
</button>
@endsection
