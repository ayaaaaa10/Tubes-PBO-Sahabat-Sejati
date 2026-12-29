<aside id="admin-sidebar" class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik Hewan Sahabat Sejati" class="w-9 h-9 rounded-lg border border-[#E2E8F0] object-cover shrink-0 bg-white">
                <div>
                    <h1 class="font-display text-sm font-bold text-[#0F172A] leading-tight">Sahabat Sejati</h1>
                    <p class="text-[11px] text-[#64748B]">Portal Admin Klinik</p>
                </div>
            </div>

            @if (auth('admin')->check())
                @php($adminUser = auth('admin')->user())
                <div class="mt-4 p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-md bg-[#EFF6FF] text-[#1D4ED8] font-display font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($adminUser->getNama(), 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#0F172A] truncate">{{ $adminUser->getNama() }}</div>
                            <div class="text-[11px] text-[#64748B] truncate">{{ $adminUser->jabatan }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <nav class="p-3 space-y-1 text-sm" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" data-ajax-nav data-pattern="admin.dashboard"
               class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.laporan.index') }}" data-ajax-nav data-pattern="admin.laporan.*"
               class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Laporan Kunjungan & Pendapatan
            </a>
            <a href="{{ route('admin.permintaan-jadwal.index') }}" data-ajax-nav data-pattern="admin.permintaan-jadwal.*"
               class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.permintaan-jadwal.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Permintaan Jadwal Dokter
            </a>
            <a href="{{ route('admin.pemeriksaan.index') }}" data-ajax-nav data-pattern="admin.pemeriksaan.*"
               class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pemeriksaan.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Kelola Pemeriksaan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}" data-ajax-nav data-pattern="admin.pembayaran.*"
               class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pembayaran.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Kelola Pembayaran
            </a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">
                Master Data Staf
            </div>

            @if (\Illuminate\Support\Facades\Route::has('admin.admins.index'))
                <a href="{{ route('admin.admins.index') }}" data-ajax-nav data-pattern="admin.admins.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.admins.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Admin
                </a>
                <a href="{{ route('admin.dokters.index') }}" data-ajax-nav data-pattern="admin.dokters.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dokters.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Dokter
                </a>
                <a href="{{ route('admin.resepsionis.index') }}" data-ajax-nav data-pattern="admin.resepsionis.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.resepsionis.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Resepsionis
                </a>
                <a href="{{ route('admin.kasirs.index') }}" data-ajax-nav data-pattern="admin.kasirs.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.kasirs.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Kasir
                </a>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('admin.pemiliks.index'))
                <a href="{{ route('admin.pemiliks.index') }}" data-ajax-nav data-pattern="admin.pemiliks.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pemiliks.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Pemilik &amp; Hewan
                </a>
            @else
                <span aria-disabled="true" class="block cursor-not-allowed rounded-lg px-3 py-2 text-sm text-[#94A3B8]">
                    Kelola Pemilik &amp; Hewan
                </span>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('admin.antreans.index'))
                <a href="{{ route('admin.antreans.index') }}" data-ajax-nav data-pattern="admin.antreans.*"
                   class="admin-nav-link block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.antreans.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Antrean
                </a>
            @else
                <span aria-disabled="true" class="block cursor-not-allowed rounded-lg px-3 py-2 text-sm text-[#94A3B8]">
                    Kelola Antrean
                </span>
            @endif
        </nav>
    </div>

    <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>

<script>
(function () {
    if (window.__adminAjaxNavReady) return;
    window.__adminAjaxNavReady = true;

    const ACTIVE_CLASSES = ['bg-[#EFF6FF]', 'text-[#1D4ED8]', 'font-semibold'];
    const INACTIVE_CLASSES = ['text-[#64748B]', 'hover:bg-[#F1F5F9]', 'hover:text-[#0F172A]'];

    function syncSidebarActive(targetHref) {
        const targetPath = new URL(targetHref, window.location.origin).pathname;
        document.querySelectorAll('#admin-sidebar a[data-ajax-nav]').forEach(function (link) {
            const linkPath = new URL(link.href, window.location.origin).pathname;
            const isActive = targetPath === linkPath || targetPath.startsWith(linkPath + '/');
            ACTIVE_CLASSES.forEach(c => link.classList.toggle(c, isActive));
            INACTIVE_CLASSES.forEach(c => link.classList.toggle(c, !isActive));
        });
    }

    async function navigateAjax(url, pushHistory) {
        const currentShell = document.querySelector('#admin-sidebar + div');
        if (!currentShell) {
            window.location.href = url;
            return;
        }

        currentShell.style.opacity = '0.65';

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });

            if (!response.ok || response.redirected && new URL(response.url).pathname === '/login') {
                window.location.href = url;
                return;
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextShell = doc.querySelector('#admin-sidebar + div');

            if (!nextShell) {
                window.location.href = url;
                return;
            }

            currentShell.replaceWith(nextShell);
            document.title = doc.title;
            syncSidebarActive(response.url || url);

            if (pushHistory) {
                history.pushState({ ajaxUrl: response.url || url }, doc.title, response.url || url);
            }

            // Jalankan ulang script inline jika ada pada konten baru
            nextShell.querySelectorAll('script').forEach(function (oldScript) {
                const s = document.createElement('script');
                if (oldScript.src) {
                    s.src = oldScript.src;
                } else {
                    s.textContent = oldScript.textContent;
                }
                oldScript.replaceWith(s);
            });
        } catch (err) {
            window.location.href = url;
        }
    }

    document.addEventListener('click', function (e) {
        const link = e.target.closest('#admin-sidebar a[data-ajax-nav]');
        if (!link) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

        e.preventDefault();
        if (link.href === window.location.href) return;
        navigateAjax(link.href, true);
    });

    window.addEventListener('popstate', function () {
        navigateAjax(window.location.href, false);
    });
})();
</script>
