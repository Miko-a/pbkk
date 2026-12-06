<?php /** @var array $e event dari EventModel::publicListing() */
$ts      = strtotime($e['event_date']);
$left    = isset($e['available']) ? (int) $e['available'] : null;
$soldOut = $left !== null && $left <= 0;
$almost  = $left !== null && $left > 0 && $left <= 25;
?>
<div class="card event-card">
    <div class="poster-wrap">
        <img class="poster" src="<?= poster_url($e['poster'], $e['event_name']) ?>" alt="Poster <?= esc($e['event_name']) ?>" loading="lazy">
        <div class="date-chip"><b><?= date('j', $ts) ?></b><small><?= esc(mb_substr(bulan_id((int) date('n', $ts)), 0, 3)) ?></small></div>
        <?php if ($soldOut) : ?><span class="flag tk-badge is-danger">Habis</span><?php elseif ($almost) : ?><span class="flag tk-badge is-warning">Tersisa <?= $left ?></span><?php endif ?>
    </div>
    <div class="card-body">
        <span class="chip mb-2"><?= esc($e['category_name'] ?? '') ?></span>
        <h3 class="mb-2"><a class="stretched-link" href="<?= site_url('events/' . $e['slug']) ?>"><?= esc($e['event_name']) ?></a></h3>
        <div class="text-muted small mb-1"><i class="bi bi-calendar-event me-1"></i><?= tgl($e['event_date']) ?> · <?= jam($e['start_time']) ?> WIB</div>
        <div class="text-muted small text-truncate"><i class="bi bi-geo-alt me-1"></i><?= esc($e['venue']) ?></div>
    </div>
    <div class="event-stub">
        <div>
            <div class="stub-note">Mulai dari</div>
            <div class="price"><?= $e['min_price'] === null ? '—' : ((float) $e['min_price'] === 0.0 ? 'Gratis' : rupiah($e['min_price'])) ?></div>
        </div>
        <?php if (! $soldOut && ! $almost && $left !== null) : ?><div class="stub-note text-end"><?= number_format($left, 0, ',', '.') ?> tiket</div><?php endif ?>
    </div>
</div>
