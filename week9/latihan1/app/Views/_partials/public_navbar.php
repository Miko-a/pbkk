<nav class="navbar navbar-expand-md navbar-dark bg-gradient-primary shadow">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="<?= site_url('/') ?>">
            <i class="fas fa-fire"></i> Latihan 1 CI4
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#publicNav"
                aria-controls="publicNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item <?= url_is('/') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                </li>
                <li class="nav-item <?= url_is('about') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('about') ?>">About</a>
                </li>
                <li class="nav-item <?= url_is('contact') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('contact') ?>">Contact</a>
                </li>
                <li class="nav-item">
                    <?php if (session('logged_in')): ?>
                        <a class="nav-link" href="<?= site_url('admin') ?>"><i class="fas fa-tachometer-alt"></i> Admin</a>
                    <?php else: ?>
                        <a class="nav-link" href="<?= site_url('login') ?>"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <?php endif ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
