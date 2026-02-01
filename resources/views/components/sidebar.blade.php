<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme pt-4">
    <div class="app-brand demo">
        <a href="{{ route('pegawai.index') }}" class="app-brand-link">
            {{-- <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/SMKN2.png') }}" alt="SMKN2 Logo" width="40" height="40">
            </span> --}}
            <span class="app-brand-text demo menu-text fw-bold text-uppercase ms-2">HRIS</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        {{-- Sidebar admin --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Admin</span>
        </li>

        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('pegawai.index') ? 'active' : '' }}">
            <a href="{{ route('pegawai.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('pegawai.index') ? 'active' : '' }}">
            <a href="{{ route('pegawai.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div data-i18n="Analytics">Pegawai</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('gaji-pegawai.*') ? 'active' : '' }}">
            <a href="{{ route('gaji-pegawai.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-wallet"></i>
                <div data-i18n="Analytics">Gaji Pegawai</div>
            </a>
        </li>
        
        <li class="menu-item {{ request()->routeIs('kenaikan-gaji.*') ? 'active' : '' }}">
            <a href="{{ route('kenaikan-gaji.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-money"></i>
                <div data-i18n="Analytics">Kenaikan Gaji</div>
            </a>
        </li>

        
    </ul>
</aside>
