<!-- Sidebar -->
<aside class="left-sidebar sidebar" data-sidebarbg="skin6">
    <div class="scroll-sidebar">

        <!-- Sidebar Header / Logo -->
        <div class="sidebar-header d-flex align-items-center justify-content-center"
             style="padding: 5px 0; margin-top: -5px; border-bottom: 1px solid #dee2e6; background-color: #fff;">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <!-- Logo Icon -->
                <img src="{{ asset('assets/images/logo-icon.png') }}"
                     alt="Logo" width="36" class="me-2" style="margin-top:-12px;">
                <!-- Logo Text -->
                <img src="{{ asset('assets/images/logo-text.png') }}"
                     alt="Logo Text" height="22" style="margin-top:-10px;">
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="sidebar-nav mt-2">
            <ul id="sidebarnav">
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa fa-home me-2"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                        <i class="fa fa-user-shield me-2"></i>
                        <span class="hide-menu">Admin</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('kasir.index') }}"
                       class="sidebar-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                        <i class="fa fa-user me-2"></i>
                        <span class="hide-menu">Kasir</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.index') }}"
                       class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                        <i class="fa fa-users me-2"></i>
                        <span class="hide-menu">Pelanggan</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('sepatu.index') }}"
                       class="sidebar-link {{ request()->routeIs('sepatu.*') ? 'active' : '' }}">
                        <i class="fa fa-shoe-prints me-2"></i>
                        <span class="hide-menu">Data Sepatu</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('transaksi.index') }}"
                       class="sidebar-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                        <i class="fa fa-shopping-cart me-2"></i>
                        <span class="hide-menu">Transaksi</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('detail-transaksi.index') }}"
                       class="sidebar-link {{ request()->routeIs('detail-transaksi.*') ? 'active' : '' }}">
                        <i class="fa fa-list me-2"></i>
                        <span class="hide-menu">Detail Transaksi</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('laporan-penjualan.index') }}"
                       class="sidebar-link {{ request()->routeIs('laporan-penjualan.index') ? 'active' : '' }}">
                        <i class="fa fa-chart-line me-2"></i>
                        <span class="hide-menu">Laporan Penjualan</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!-- End Sidebar -->
