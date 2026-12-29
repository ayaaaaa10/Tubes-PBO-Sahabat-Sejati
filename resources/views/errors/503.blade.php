@extends('errors.layout')

@section('code', '503')
@section('title', 'Layanan Tidak Tersedia')
@section('subtitle', 'Service Unavailable')
@section('heading', 'Server sedang pemeliharaan atau beban tinggi')
@section('message', 'Portal Klinik Hewan Sahabat Sejati sedang menjalani pemeliharaan singkat. Halaman akan memeriksa ulang ketersediaan secara otomatis.')
@section('hint', 'Tunggu beberapa detik hingga sistem kembali online.')
@section('pill', 'Silakan coba beberapa saat lagi')

@section('icon')
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z"/>
</svg>
@endsection

@section('interactive')
<div class="p-3 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs text-[#1E40AF] font-medium">
    Pemeriksaan ulang otomatis dalam <strong id="maint-countdown" class="tabular-nums">15</strong> detik...
</div>
<script>
    (function () {
        let sec = 15;
        const el = document.getElementById('maint-countdown');
        const timer = setInterval(function () {
            sec--;
            if (el) el.textContent = Math.max(0, sec);
            if (sec <= 0) {
                clearInterval(timer);
                window.location.reload();
            }
        }, 1000);
    })();
</script>
@endsection

@section('status_list')
<button type="button" data-tip="Sistem sedang menjalani pemeliharaan terjadwal atau pembaruan."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Pemeliharaan</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Berjalan</span>
</button>
<button type="button" data-tip="Kapasitas server sedang dijaga agar data transaksi klinik tetap aman."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Trafik Tinggi</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Terkendali</span>
</button>
<button type="button" data-tip="Status ini bersifat sementara dan halaman akan muat ulang otomatis."
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] text-xs cursor-pointer text-left">
    <span class="font-medium text-[#0F172A]">Sementara</span>
    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-[10px] font-semibold">Auto-cek</span>
</button>
@endsection
