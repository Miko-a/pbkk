<?php
use App\Services\ReportService;
/** @var array $report */
$f = $report['filters'];
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title><?= esc($report['title']) ?></title>
<style>
  @page { margin: 30px 28px; }
  body { font-family: 'DejaVu Sans', sans-serif; color: #14284B; font-size: 9.5px; }
  h1 { color: #123B72; font-size: 18px; margin: 0 0 2px; } h1 span { color: #E9A21A; }
  .muted { color: #475569; }
  table { width: 100%; border-collapse: collapse; margin-top: 12px; }
  th { background: #123B72; color: #fff; text-align: left; font-size: 8.5px; text-transform: uppercase; padding: 6px 6px; }
  td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
  tr:nth-child(even) td { background: #f8fafc; }
  .r { text-align: right; }
  .sum { margin-top: 14px; width: auto; } .sum td { border: 0; background: none !important; padding: 2px 14px 2px 0; font-size: 11px; } .sum td.v { font-weight: bold; color: #123B72; }
</style></head><body>
<h1>TIKET<span>IN</span> · <?= esc($report['title']) ?></h1>
<div class="muted">
  <?php if (! empty($f['from']) || ! empty($f['to'])) : ?>Periode: <?= $f['from'] ? tgl($f['from']) : 'awal' ?> s/d <?= $f['to'] ? tgl($f['to']) : 'sekarang' ?> · <?php endif ?>
  Dicetak: <?= waktu(date('Y-m-d H:i:s')) ?><?= $by ? ' oleh ' . esc($by) : '' ?>
</div>

<table>
  <thead><tr><?php foreach ($report['columns'] as $c) : ?><th class="<?= in_array($c[2], ['int', 'money', 'percent'], true) ? 'r' : '' ?>"><?= esc($c[1]) ?></th><?php endforeach ?></tr></thead>
  <tbody>
  <?php if (! $report['rows']) : ?><tr><td colspan="<?= count($report['columns']) ?>" class="muted" style="text-align:center;padding:18px">Tidak ada data pada filter ini.</td></tr><?php endif ?>
  <?php foreach ($report['rows'] as $row) : ?>
    <tr><?php foreach ($report['columns'] as [$key, , $type]) : ?><td class="<?= in_array($type, ['int', 'money', 'percent'], true) ? 'r' : '' ?>"><?= esc(ReportService::format($row[$key] ?? null, $type)) ?></td><?php endforeach ?></tr>
  <?php endforeach ?>
  </tbody>
</table>

<?php if (! empty($report['summary'])) : ?>
<table class="sum"><?php foreach ($report['summary'] as [$label, $value, $type]) : ?>
  <tr><td><?= esc($label) ?></td><td class="v"><?= esc(ReportService::format($value, $type)) ?></td></tr>
<?php endforeach ?></table>
<?php endif ?>
</body></html>
