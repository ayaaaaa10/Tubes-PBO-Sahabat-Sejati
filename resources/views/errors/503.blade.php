@extends('errors.layout')

@section('code', '503')
@section('title', 'Layanan Tidak Tersedia')
@section('badge', 'Pemeliharaan Sistem')
@section('heading', 'Sistem sedang dalam pemeliharaan singkat')
@section('message', 'Portal Klinik Hewan Sahabat Sejati sedang menjalani pembaruan atau beban tinggi sementara. Halaman akan memeriksa ulang ketersediaan secara otomatis.')

@section('interactive')
<div class="p-3.5 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-3">
    <span class="text-xs text-[#1E40AF] font-medium">
        Pemeriksaan ulang otomatis dalam <strong id="maint-countdown" class="tabular-nums">15</strong> detik...
    </span>
    <button type="button" onclick="window.location.reload()" class="px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium cursor-pointer">
        Cek Sekarang
    </button>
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
