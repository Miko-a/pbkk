<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalProducts ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-shopping-basket fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Rata-rata Harga</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($averagePrice, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jumlah User</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalUsers ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Produk Terbaru</h6>
        <a href="<?= site_url('admin/products') ?>" class="btn btn-sm btn-primary">Lihat semua</a>
    </div>
    <div class="card-body">
        <?php if ($latestProducts === []): ?>
            <p class="mb-0 text-muted">Belum ada produk.</p>
        <?php else: ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($latestProducts as $product): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <?= esc($product['name']) ?>
                        <span class="text-gray-800">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
