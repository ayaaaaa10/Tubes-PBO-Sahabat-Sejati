@extends('errors.layout')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')
@section('badge', 'Batas Kecepatan Akses')
@section('heading', 'Permintaan terlalu cepat dalam waktu singkat')
@section('message', 'Sistem membatasi jumlah permintaan sementara waktu untuk menjaga kestabilan server klinik. Tunggu beberapa detik sebelum mencoba lagi.')

@section('interactive')
<div class="p-3.5 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-3">
    <span class="text-xs text-[#1E40AF] font-medium">
        Siap dicoba ulang dalam <strong id="retry-countdown" class="tabular-nums">10</strong> detik...
    </span>
    <button type="button" id="retry-now-btn" onclick="window.location.reload()" class="px-3 py-1.5 rounded-lg bg-white border border-[#BFDBFE] text-[#1D4ED8] hover:bg-[#DBEAFE] text-xs font-medium cursor-pointer">
        Coba Sekarang
    </button>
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
                    el.parentElement.innerHTML = 'Batas tunggu selesai. Anda dapat memuat ulang halaman sekarang.';
                }
            }
        }, 1000);
    })();
</script>
@endsection
