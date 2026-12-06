<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h1 class="h3 mb-1">Jelajahi Acara</h1>
    <p class="text-muted mb-4">Temukan acara yang cocok untukmu.</p>

    <form class="card card-body mb-4" method="get" action="<?= site_url('events') ?>" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-lg-4"><label class="form-label" for="q">Kata kunci</label>
                <input class="form-control" id="q" type="search" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Nama acara, lokasi…"></div>
            <div class="col-sm-6 col-lg-2"><label class="form-label" for="category">Kategori</label>
                <select class="form-select" id="category" name="category"><option value="">Semua</option>
                    <?php foreach ($categories as $c) : ?><option value="<?= (int) $c['id'] ?>" <?= (int) service('request')->getGet('category') === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?>
                </select></div>
            <div class="col-sm-6 col-lg-2"><label class="form-label" for="date">Mulai tanggal</label>
                <input class="form-control" id="date" type="date" name="date" value="<?= esc((string) service('request')->getGet('date')) ?>"></div>
            <div class="col-sm-6 col-lg-2"><label class="form-label" for="sort">Urutkan</label>
                <select class="form-select" id="sort" name="sort">
                    <?php foreach (['date' => 'Tanggal terdekat', 'price' => 'Harga terendah', 'newest' => 'Terbaru'] as $k => $v) : ?><option value="<?= $k ?>" <?= ((string) service('request')->getGet('sort') ?: 'date') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?>
                </select></div>
            <div class="col-sm-6 col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i>Cari</button>
                <a class="btn btn-outline-secondary" href="<?= site_url('events') ?>" aria-label="Reset filter"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    <?php if (! $events) : ?>
        <div class="card"><div class="empty"><i class="bi bi-search"></i>Tidak ada acara yang cocok dengan pencarian Anda.</div></div>
    <?php else : ?>
        <div class="row g-4">
            <?php foreach ($events as $i => $e) : ?><div class="col-sm-6 col-lg-4 tilt-<?= $i % 3 ?>"><?= view('partials/event_card', ['e' => $e]) ?></div><?php endforeach ?>
        </div>
        <div class="mt-4"><?= $pager->links('events', 'bootstrap') ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
