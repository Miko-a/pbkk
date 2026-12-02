<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>"><i class="fas fa-store"></i> TokoKita</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#storeNav"
                aria-controls="storeNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="storeNav">
            <form class="form-inline my-2 my-lg-0 mx-lg-4 flex-grow-1" action="<?= site_url('/') ?>" method="get" role="search">
                <div class="input-group w-100">
                    <input class="form-control" type="search" name="q" placeholder="Cari produk..." aria-label="Cari produk"
                           value="<?= esc((string) service('request')->getGet('q'), 'attr') ?>">
                    <div class="input-group-append">
                        <button class="btn btn-light" type="submit" aria-label="Cari"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <ul class="navbar-nav ml-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link<?= url_is('keranjang') ? ' active' : '' ?>" href="<?= site_url('keranjang') ?>">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                        <?php if (cart_count() > 0): ?><span class="badge badge-light"><?= cart_count() ?></span><?php endif ?>
                    </a>
                </li>

                <?php if (session('role') === 'customer'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="akunMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> <?= esc(session('name')) ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="akunMenu">
                            <a class="dropdown-item" href="<?= site_url('pesanan') ?>"><i class="fas fa-receipt fa-fw"></i> Pesanan Saya</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= site_url('logout') ?>"><i class="fas fa-sign-out-alt fa-fw"></i> Logout</a>
                        </div>
                    </li>
                <?php elseif (session('role') === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin') ?>"><i class="fas fa-tachometer-alt"></i> Panel Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('logout') ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm ml-lg-2" href="<?= site_url('register') ?>">Daftar</a></li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>
