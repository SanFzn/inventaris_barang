<aside class="col-md-3 col-lg-2 px-0 sidebar collapse" id="appSidebar">
    <div class="sidebar-mobile-brand d-flex d-md-none align-items-center gap-2 mx-3 mt-3 mb-2 px-2 py-2">
        <span class="sidebar-mobile-brand-logo">
            <img src="{{ asset('images/logo.png') }}" alt="" aria-hidden="true">
        </span>
        <span class="sidebar-mobile-brand-copy">
            <strong>PT. CGY</strong>
            <small>Inventaris Barang</small>
        </span>
    </div>

    <div class="sidebar-desktop-brand d-none d-md-flex align-items-center gap-2 px-4 py-4 text-dark">
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="PT Cakrawala Global Yaksa" class="company-logo rounded-circle" style="width: 30px; height: 30px;">
            <span class="fw-bold fs-6 px-2">PT. CGY</span>
        </div>
    </div>

    <nav class="nav flex-column gap-1 px-3 flex-grow-1">
        <div class="sidebar-section-label d-md-none">Menu utama</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" aria-label="Dashboard" title="Dashboard">
            <i class="bi bi-grid-1x2-fill me-2"></i><span class="sidebar-link-label">Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}" aria-label="{{ Auth::user()->isAdmin() ? 'Kelola Aset' : 'Daftar Aset' }}" title="{{ Auth::user()->isAdmin() ? 'Kelola Aset' : 'Daftar Aset' }}">
            <i class="bi bi-boxes me-2"></i>
            <span class="sidebar-link-label">{{ Auth::user()->isAdmin() ? 'Kelola Aset' : 'Daftar Aset' }}</span>
        </a>
        {{-- <a class="nav-link {{ request()->routeIs('qr.index') ? 'active' : '' }}" href="{{ route('qr.index') }}" aria-label="Pindai dan Lacak QR" title="Pindai dan Lacak QR">
            <i class="bi bi-qr-code-scan me-2"></i><span class="sidebar-link-label">Pindai dan Lacak QR</span>
        </a> --}}
        @if (!Auth::user()->isAdmin())
            <a class="nav-link {{ request()->routeIs('loans.my') ? 'active' : '' }}" href="{{ route('loans.my') }}" aria-label="Peminjaman Saya" title="Peminjaman Saya">
                <i class="bi bi-clock-history me-2"></i><span class="sidebar-link-label">Peminjaman Saya</span>
            </a>
        @endif
        @if (Auth::user()->isAdmin())
            <a class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : '' }}" href="{{ route('approvals.index') }}" aria-label="Kelola Peminjaman" title="Kelola Peminjaman">
                <i class="bi bi-clipboard-check me-2"></i><span class="sidebar-link-label">Kelola Peminjaman</span>
                <span class="badge bg-danger rounded-pill px-2 ms-auto {{ ($pendingApprovalsCount ?? 0) > 0 ? '' : 'd-none' }}" id="sidebar-approvals-badge">
                    {{ $pendingApprovalsCount ?? 0 }}
                </span>
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.loans') }}" aria-label="Laporan Peminjaman" title="Laporan Peminjaman">
                <i class="bi bi-file-earmark-text me-2"></i><span class="sidebar-link-label">Laporan Peminjaman</span>
            </a>
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}" aria-label="Kelola Pengguna" title="Kelola Pengguna">
                <i class="bi bi-people me-2"></i><span class="sidebar-link-label">Kelola Pengguna</span>
            </a>
        @endif
        <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}" aria-label="Pusat Notifikasi" title="Pusat Notifikasi">
            <i class="bi bi-bell me-2"></i><span class="sidebar-link-label">Pusat Notifikasi</span>
            @if (($notificationUnreadCount ?? 0) > 0)
                <span class="badge rounded-pill ms-auto sidebar-notification-badge">{{ $notificationUnreadCount }}</span>
            @endif
        </a>
        @if (Auth::user()->isAdmin())
            <a class="nav-link {{ request()->routeIs('qr.labels') ? 'active' : '' }}" href="{{ route('qr.labels') }}" aria-label="Cetak Label QR" title="Cetak Label QR">
                <i class="bi bi-printer me-2"></i><span class="sidebar-link-label">Cetak Label QR</span>
            </a>
        @endif

        {{-- Logout Sejajar Menu --}}
        <div class="mt-md-auto pt-2 pt-md-3 border-top border-secondary border-opacity-25 pb-2 pb-md-3 sidebar-logout-wrapper">
            <div class="sidebar-mobile-session d-md-none">
                <div class="sidebar-mobile-session-heading">
                    <span><i class="bi bi-shield-check me-1" aria-hidden="true"></i>Sesi Pengguna</span>
                    <span class="sidebar-mobile-session-role">{{ Auth::user()->role }}</span>
                </div>
                <strong>{{ Auth::user()->name }}</strong>
                <small class="text-capitalize">{{ Auth::user()->role }}</small>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="logout-form m-0 w-100">
                @csrf
                <button type="submit" class="nav-link logout-nav-link" aria-label="Logout" title="Logout">
                    <i class="bi bi-box-arrow-right me-2"></i><span class="sidebar-link-label">Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>

<button type="button" class="sidebar-backdrop" data-bs-toggle="collapse" data-bs-target="#appSidebar"
    aria-controls="appSidebar" aria-label="Tutup menu navigasi"></button>

{{-- Logout Confirmation Modal --}}
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="rounded-circle bg-light text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
                <h2 class="h5 fw-bold mb-2" id="logoutConfirmModalLabel">Keluar dari aplikasi?</h2>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger px-4" id="confirmLogoutButton"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </div>
            </div>
        </div>
    </div>
</div>
