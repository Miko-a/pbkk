<?= $this->extend('layouts/frontend') ?>
<?php
/** URL katalog dengan filter saat ini, diganti sebagian oleh $changes. */
$url      = static fn (array $changes): string => site_url('produk') . '?' . http_build_query(array_filter(array_merge($filter, $changes), static fn ($v) => $v !== '' && $v !== null));
$filtered = $filter['q'] !== '' || $filter['min'] !== '' || $filter['max'] !== '';
$crumbs   = $current === null ? [['Beranda', '/'], ['Katalog', null]] : [['Beranda', '/'], ['Katalog', 'produk'], [$current['name'], null]];
$head     = [
    'eyebrow' => $current === null ? 'Semua koleksi' : 'Koleksi',
    'heading' => $title,
    'text'    => $pager->getTotal() . ' produk ditemukan' . ($filter['q'] !== '' ? ' untuk “' . $filter['q'] . '”' : ''),
    'crumbs'  => $crumbs,
];
?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<nav class="chip-row justify-content-center mb-4" aria-label="Kategori">
    <a href="<?= esc($url(['kategori' => null, 'page' => null]), 'attr') ?>" class="chip<?= $filter['kategori'] === '' ? ' active' : '' ?>"<?= $filter['kategori'] === '' ? ' aria-current="true"' : '' ?>>Semua</a>
    <?php foreach ($categories as $c): ?>
        <a href="<?= esc($url(['kategori' => $c['slug'], 'page' => null]), 'attr') ?>" class="chip<?= $c['slug'] === $filter['kategori'] ? ' active' : '' ?>"<?= $c['slug'] === $filter['kategori'] ? ' aria-current="true"' : '' ?>><?= esc($c['name']) ?></a>
    <?php endforeach ?>
</nav>

<form action="<?= site_url('produk') ?>" method="get" class="toolbar">
    <?php if ($filter['kategori'] !== ''): ?><input type="hidden" name="kategori" value="<?= esc($filter['kategori'], 'attr') ?>"><?php endif ?>
    <div class="toolbar-row">
        <button class="btn btn-outline-primary rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#filterBody" aria-expanded="<?= $filtered ? 'true' : 'false' ?>" aria-controls="filterBody"><i class="bi bi-sliders"></i> Filter</button>
        <div class="d-flex align-items-center gap-2">
            <label for="sort" class="small text-muted text-nowrap">Urutkan</label>
            <select id="sort" name="sort" class="form-select rounded-pill">
                <?php foreach (\App\Models\ProductModel::SORTS as $key => $label): ?>
                    <option value="<?= esc($key, 'attr') ?>"<?= $filter['sort'] === $key ? ' selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach ?>
            </select>
            <button type="submit" class="btn btn-soft rounded-pill">Terapkan</button>
        </div>
    </div>
    <div class="collapse<?= $filtered ? ' show' : '' ?>" id="filterBody">
        <div class="filter-panel">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="fq">Kata kunci</label>
                    <input type="search" class="form-control" id="fq" name="q" value="<?= esc($filter['q'], 'attr') ?>" placeholder="Nama produk">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="min">Harga minimum</label>
                    <input type="number" class="form-control" id="min" name="min" min="0" step="1000" value="<?= esc($filter['min'], 'attr') ?>">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="max">Harga maksimum</label>
                    <input type="number" class="form-control" id="max" name="max" min="0" step="1000" value="<?= esc($filter['max'], 'attr') ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Terapkan filter</button>
                    <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php if ($products === []): ?>
    <?= $this->setData(['empty' => ['title' => 'Produk tidak ditemukan', 'text' => 'Coba kata kunci lain atau hapus beberapa filter.', 'url' => 'produk', 'action' => 'Lihat semua produk']])->include('partials/empty') ?>
<?php else: ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 gx-3 gx-lg-4 gy-5 mb-5">
        <?php foreach ($products as $p): ?>
            <div class="col"><?= product_card($p) ?></div>
        <?php endforeach ?>
    </div>
    <?= $pager->links() ?>
<?php endif ?>
<?= $this->endSection() ?>
