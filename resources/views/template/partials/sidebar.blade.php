<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Brand Logo" style="width:70px;" class="img-fluid">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">IKP</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item active">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>


        <!-- Components -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">All Menu</span></li>
        {{-- indeks --}}
        <li class="menu-item">
            <a href="{{ route('dashboard.indeks.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-globe-alt"></i>
                <div data-i18n="Basic">Indeks</div>
            </a>
        </li>
        <!-- / indeks -->

        <li class="menu-item">
            <a href="{{ route('dashboard.kuisioner.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-shape-square "></i>
                <div data-i18n="Basic">Kuisioner</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('dashboard.jawaban.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-edit "></i>
                <div data-i18n="Basic">Jawaban</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('dashboard.bagian.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-dashboard "></i>
                <div data-i18n="Basic">Bagian</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="cards-basic.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user "></i>
                <div data-i18n="Basic">Responden</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="cards-basic.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file "></i>
                <div data-i18n="Basic">Laporan</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="cards-basic.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-envelope "></i>
                <div data-i18n="Basic">Kritik & Saran</div>
            </a>
        </li>



    </ul>
</aside>
<!-- / Menu -->
