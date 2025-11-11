<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('home') }}" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="../assets/images/logo-dark.svg" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="{{ route('home') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="pc-item pc-caption">
                    <label>Master Data</label>
                    <i class="ti ti-database"></i>
                </li>
                <li class="pc-item">
                    <a href="{{ route('barang.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-package"></i></span>
                        <span class="pc-mtext">Barang</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="{{ route('jenis.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-category"></i></span>
                        <span class="pc-mtext">Jenis</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="{{ route('supplier.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-truck"></i></span>
                        <span class="pc-mtext">Supplier</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="{{ route('pelanggan.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-users"></i></span>
                        <span class="pc-mtext">Pelanggan</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="{{ route('penjualan.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-shopping-cart"></i></span>
                        <span class="pc-mtext">Penjualan</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="{{ route('detail-penjualan.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-list-details"></i></span>
                        <span class="pc-mtext">Detail Penjualan</span>
                    </a>
                </li>
                <li class="pc-item pc-caption">
                    <label>Pengaturan</label>
                    <i class="ti ti-settings"></i>
                </li>
                <li class="pc-item">
                    <a href="{{ route('admin.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user-shield"></i></span>
                        <span class="pc-mtext">Admin/User</span>
                    </a>
                </li>

                <li class="pc-item pc-caption">
                    <label>UI Components</label>
                    <i class="ti ti-dashboard"></i>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-menu"></i></span><span class="pc-mtext">Menu
                            levels</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <!-- menu tunggal start -->
                        <li class="pc-item"><a class="pc-link" href="#!">Level 2.1</a></li>
                        <!-- menu tunggal end -->

                        <!-- menu bercabang start -->
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">Level 2.2<span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.1</a></li>
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.2</a></li>

                            </ul>
                        </li>
                        <!-- menu bercabang end -->
                        <!-- tambahkan menu di sini 👇 (li) -->

                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>