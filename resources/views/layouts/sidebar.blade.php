<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            {{-- LOGO SESUAI ROLE --}}
            @if (session('role') == 'kasir')
                <a href="{{ route('dashboard.kasir') }}" class="b-brand text-primary">
            @elseif (session('role') == 'pegawai')
                <a href="{{ route('dashboard.pegawai') }}" class="b-brand text-primary">
            @else
                <a href="{{ route('dashboard.index') }}" class="b-brand text-primary">
            @endif
                <img src="{{ asset('assets/images/logo-butik.png') }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">
                {{-- MENU HOME --}}
                <li class="pc-item">
                    @if (session('role') == 'kasir')
                        <a href="{{ route('dashboard.kasir') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                            <span class="pc-mtext">Dashboard Kasir</span>
                        </a>
                    @elseif (session('role') == 'pegawai')
                        <a href="{{ route('dashboard.pegawai') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                            <span class="pc-mtext">Dashboard Pegawai</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard.index') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                            <span class="pc-mtext">Dashboard Admin</span>
                        </a>
                    @endif
                </li>

                {{-- MENU KHUSUS KASIR --}}
                @if (session('role') == 'kasir')
                    <li class="pc-item pc-caption">
                        <label>Menu Kasir</label>
                        <i class="ti ti-menu"></i>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('kasir.index') }}">
                            <span class="pc-micon"><i class="ti ti-user"></i></span>
                            <span class="pc-mtext">Data Kasir</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('barang.index') }}">
                            <span class="pc-micon"><i class="ti ti-package"></i></span>
                            <span class="pc-mtext">Stok Barang</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('penjualan.index') }}">
                            <span class="pc-micon"><i class="ti ti-shopping-cart"></i></span>
                            <span class="pc-mtext">Penjualan</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('detailpenjualan.index') }}">
                            <span class="pc-micon"><i class="ti ti-list"></i></span>
                            <span class="pc-mtext">Detail Penjualan</span>
                        </a>
                    </li>
                @endif

                {{-- MENU KHUSUS PEGAWAI --}}
                @if (session('role') == 'pegawai')
                    <li class="pc-item pc-caption">
                        <label>Menu Pegawai</label>
                        <i class="ti ti-menu"></i>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('barang.index') }}">
                            <span class="pc-micon"><i class="ti ti-package"></i></span>
                            <span class="pc-mtext">Stok Barang</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('pegawai.index') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-users"></i></span>
                            <span class="pc-mtext">Data Pegawai</span>
                        </a>
                    </li>

                @endif

                {{-- LOGOUT --}}
                @if (session('role'))
                    <li class="pc-item {{ request()->is('pegawai*') ? 'active' : '' }}">
                        <a href="{{ route('logout') }}" class="pc-link text-danger">
                            <i class="ti ti-logout"></i>
                            <span class="pc-mtext">Logout</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
