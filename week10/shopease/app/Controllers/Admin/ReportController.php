<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

/**
 * Rekap penjualan berdasarkan periode dan status transaksi.
 */
class ReportController extends BaseController
{
    public function index(): string
    {
        $from   = $this->validDate($this->request->getGet('dari'), date('Y-m-01'));
        $to     = $this->validDate($this->request->getGet('sampai'), date('Y-m-d'));
        $status = (string) ($this->request->getGet('status') ?? 'paid');

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $model  = new OrderModel();
        $orders = $model->report($from, $to, $status);

        $summary = ['orders' => count($orders), 'items' => 0, 'subtotal' => 0.0, 'shipping' => 0.0, 'total' => 0.0, 'paid' => 0.0];
        foreach ($orders as $o) {
            $summary['items'] += (int) $o['item_count'];
            $summary['subtotal'] += (float) $o['subtotal'];
            $summary['shipping'] += (float) $o['shipping_cost'];
            $summary['total'] += (float) $o['total'];
            if (in_array($o['status'], OrderModel::PAID_STATUSES, true)) {
                $summary['paid'] += (float) $o['total'];
            }
        }

        return view('admin/reports/index', [
            'title'       => 'Laporan Penjualan',
            'orders'      => $orders,
            'summary'     => $summary,
            'topProducts' => (new OrderModel())->topProducts($from, $to),
            'from'        => $from,
            'to'          => $to,
            'status'      => $status,
        ]);
    }

    private function validDate(mixed $value, string $default): string
    {
        $d = is_string($value) ? \DateTime::createFromFormat('!Y-m-d', $value) : false;

        return $d !== false && $d->format('Y-m-d') === $value ? $value : $default;
    }
}
