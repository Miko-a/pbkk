<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<?php
// Bangun URL filter dengan mempertahankan parameter lain.
$filterUrl = static function (array $ubah) use ($q, $kategori, $sort): string {
    $params = array_filter(array_merge(['q' => $q, 'kategori' => $kategori, 'sort' => $sort === 'terbaru' ? '' : $sort], $ubah), static fn ($v) => $v !== '' && $v !== null);

    return site_url('/') . ($params === [] ? '' : '?' . http_build_query($params));
};
?>

<?php if ($q === '' && $kategori === ''): ?>
    <div class="jumbotron bg-white shadow-sm py-4 mb-4">
        <h1 class="h3 font-weight-bold">Selamat datang di TokoKita <span aria-hidden="true">👋</span></h1>
        <p class="mb-0 text-muted">Belanja elektronik, fashion, buku, dan kebutuhan harian. Keranjang bisa dipakai tanpa login, login baru diperlukan saat checkout.</p>
    </div>
<?php endif ?>

<div class="row">
    <aside class="col-lg-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white font-weight-bold">Kategori</div>
            <div class="list-group list-group-flush">
                <a href="<?= $filterUrl(['kategori' => '']) ?>" class="list-group-item list-group-item-action<?= $kategori === '' ? ' active' : '' ?>">Semua produk</a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= $filterUrl(['kategori' => $c['slug']]) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center<?= $kategori === $c['slug'] ? ' active' : '' ?>">
                        <?= esc($c['name']) ?>
                        <span class="badge badge-pill <?= $kategori === $c['slug'] ? 'badge-light' : 'badge-secondary' ?>"><?= $c['product_count'] ?></span>
                    </a>
                <?php endforeach ?>
            </div>
        </div>
    </aside>

    <section class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-2">
                <?= $activeCategory ? esc($activeCategory['name']) : 'Semua Produk' ?>
                <?php if ($q !== ''): ?><small class="text-muted">&middot; hasil pencarian "<?= esc($q) ?>"</small><?php endif ?>
            </h2>
            <form method="get" action="<?= site_url('/') ?>" class="form-inline mb-2">
                <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= esc($q, 'attr') ?>"><?php endif ?>
                <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= esc($kategori, 'attr') ?>"><?php endif ?>
                <label for="sort" class="small mr-2">Urutkan</label>
                <select id="sort" name="sort" class="custom-select custom-select-sm" onchange="this.form.submit()">
                    <?php foreach ($sorts as $key => [$label]): ?>
                        <option value="<?= $key ?>"<?= $sort === $key ? ' selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach ?>
                </select>
            </form>
        </div>

        <?php if ($products === []): ?>
            <div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
                <i class="fas fa-search fa-2x mb-3"></i><br>Produk tidak ditemukan.
                <a href="<?= site_url('/') ?>">Lihat semua produk</a>
            </div></div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($products as $p): ?>
                    <div class="col-6 col-md-4 col-xl-3 mb-4"><?= product_card($p) ?></div>
                <?php endforeach ?>
            </div>
            <?= $pager->links('default', 'bootstrap') ?>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>
