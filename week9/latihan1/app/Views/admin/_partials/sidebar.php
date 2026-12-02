<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-apple-alt"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Toko Buah</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= url_is('admin') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('admin') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Data</div>

    <li class="nav-item <?= url_is('admin/products*') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('admin/products') ?>">
            <i class="fas fa-fw fa-shopping-basket"></i>
            <span>Produk</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Halaman Publik</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('/') ?>">
            <i class="fas fa-fw fa-home"></i>
            <span>Home (Biodata)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('about') ?>">
            <i class="fas fa-fw fa-info-circle"></i>
            <span>About</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('contact') ?>">
            <i class="fas fa-fw fa-address-book"></i>
            <span>Contact</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Kecilkan sidebar"></button>
    </div>
</ul>
