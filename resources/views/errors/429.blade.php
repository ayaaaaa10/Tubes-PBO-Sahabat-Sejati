@extends('errors.layout')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')
@section('subtitle', 'Batas Permintaan Tercapai')
@section('heading', 'Permintaan terlalu cepat dalam waktu singkat')
@section('message', 'Sistem membatasi jumlah akses sementara untuk menjaga kestabilan server klinik.')
@section('hint', 'Tunggu hitung mundur selesai, lalu halaman siap dimuat ulang.')
@section('pill', 'Tunggu beberapa detik sebelum mencoba lagi')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
</svg>
@endsection

@section('interactive')
<div class="p-3 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs text-[#1E40AF] font-medium">
    Siap dicoba ulang dalam <strong id="retry-countdown" class="tabular-nums">10</strong> detik...
</div>
<script>
    (function () {
        let sec = 10;
        const el = document.getElementById('retry-countdown');
        const timer = setInterval(function () {
            sec--;
            if (el) el.textContent = Math.max(0, sec);
            if (sec <= 0) {
                clearInterval(timer);
                if (el && el.parentElement) {
                    el.parentElement.textContent = 'Batas tunggu selesai. Klik Muat Ulang untuk mencoba lagi.';
                }
            }
        }, 1000);
    })();
</script>
@endsection

@section('status_list')
<button type="button" data-tip="Lalu lintas permintaan dari sesi Anda sementara dibatasi."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Trafik Tinggi</span>
    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[10px] font-semibold">Dibatasi</span>
</button>
<button type="button" data-tip="Pembatasan ini hanya sementara (sekitar 10 detik)."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Sifat Gangguan</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Sementara</span>
</button>
<button type="button" data-tip="Server database dan layanan klinik tetap berjalan aman."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Server Klinik</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Normal</span>
</button>
@endsection
