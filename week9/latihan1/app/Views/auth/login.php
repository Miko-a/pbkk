<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->include('admin/_partials/head') ?>
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-apple-alt fa-3x text-primary mb-3"></i>
                            <h1 class="h4 text-gray-900">Login Admin Toko Buah</h1>
                        </div>

                        <?= $this->include('admin/_partials/flash') ?>

                        <form class="user" action="<?= site_url('login') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <input type="text" name="login" class="form-control form-control-user"
                                       placeholder="Username atau email" aria-label="Username atau email"
                                       value="<?= esc(old('login', '', false), 'attr') ?>" required autofocus>
                            </div>
                            <div class="form-group">
                                <input type="password" name="password" class="form-control form-control-user"
                                       placeholder="Password" aria-label="Password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
                        </form>

                        <hr>
                        <div class="text-center small text-muted">
                            Akun latihan: <code>admin / admin123</code> atau <code>staff / staff123</code>
                        </div>
                        <div class="text-center mt-2">
                            <a class="small" href="<?= site_url('/') ?>">&larr; Kembali ke halaman biodata</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $this->include('admin/_partials/js') ?>
</body>
</html>
