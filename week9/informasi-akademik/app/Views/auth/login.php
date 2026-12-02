<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->include('partials/head') ?>
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-university fa-3x text-primary mb-3"></i>
                            <h1 class="h4 text-gray-900 mb-1">Sistem Informasi Akademik</h1>
                            <p class="small text-muted mb-0"><?= esc(config('Akademik')->namaKampus) ?></p>
                        </div>

                        <?= $this->include('partials/flash') ?>

                        <form class="user" action="<?= site_url('login') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <input type="text" name="username" class="form-control form-control-user" required autofocus
                                       placeholder="Username / NIP / NRP" aria-label="Username, NIP, atau NRP"
                                       value="<?= esc(old('username', '', false), 'attr') ?>">
                            </div>
                            <div class="form-group">
                                <input type="password" name="password" class="form-control form-control-user" required
                                       placeholder="Password" aria-label="Password">
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
                        </form>

                        <hr>
                        <div class="small text-muted">
                            <p class="mb-1 font-weight-bold">Akun contoh (password awal = username):</p>
                            <table class="table table-sm table-borderless mb-0 small">
                                <tr><td>Admin</td><td><code>admin</code> / <code>admin123</code></td></tr>
                                <tr><td>Dosen</td><td><code>198001012005011001</code></td></tr>
                                <tr><td>Mahasiswa</td><td><code>5025241001</code></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $this->include('partials/scripts') ?>
</body>
</html>
