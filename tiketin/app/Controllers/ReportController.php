<?php

namespace App\Controllers;

use App\Services\PdfService;
use App\Services\ReportService;
use App\Exceptions\ForbiddenException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Laporan (FR-061 s/d FR-067): tampil di web, unduh PDF dan Excel (XLSX). */
class ReportController extends BaseController
{
    private const PREVIEW_LIMIT = 200;

    public function index(): string
    {
        $type    = array_key_exists((string) $this->request->getGet('type'), ReportService::TYPES) ? (string) $this->request->getGet('type') : 'sales';
        $filters = $this->filters();
        $report  = (new ReportService())->build($type, $filters, $this->manageableEventIds());

        $total        = count($report['rows']);
        $report['rows'] = array_slice($report['rows'], 0, self::PREVIEW_LIMIT);

        return view('admin/reports/index', [
            'title'  => 'Laporan',
            'type'   => $type,
            'report' => $report,
            'total'  => $total,
            'limit'  => self::PREVIEW_LIMIT,
            'events' => $this->eventOptions(),
            'query'  => http_build_query(array_filter(['event_id' => $filters['event_id'], 'from' => $filters['from'], 'to' => $filters['to']])),
        ]);
    }

    public function export(string $type)
    {
        if (! array_key_exists($type, ReportService::TYPES)) {
            throw PageNotFoundException::forPageNotFound('Jenis laporan tidak dikenal.');
        }
        $format  = $this->request->getGet('format') === 'xlsx' ? 'xlsx' : 'pdf';
        $service = new ReportService();
        $report  = $service->build($type, $this->filters(), $this->manageableEventIds());
        $name    = 'Laporan-' . ucfirst($type) . '-' . date('Ymd-His');

        log_activity('report_export', 'Mengunduh laporan ' . $type . ' (' . $format . ')');

        if ($format === 'xlsx') {
            return $this->response
                ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '.xlsx"')
                ->setBody($service->toXlsx($report));
        }

        $landscape = count($report['columns']) > 5;
        $pdf       = (new PdfService())->render(view('pdf/report', ['report' => $report, 'by' => session()->get('name')]), 'A4', $landscape ? 'landscape' : 'portrait');

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '.pdf"')->setBody($pdf);
    }

    // ---------------------------------------------------------------- privat

    /** @return array{event_id:int|null, from:string|null, to:string|null} */
    private function filters(): array
    {
        $date = static function ($v): ?string {
            $d = \DateTime::createFromFormat('Y-m-d', (string) $v);

            return $d && $d->format('Y-m-d') === $v ? $v : null;
        };

        $eventId = (int) $this->request->getGet('event_id') ?: null;
        if ($eventId) {
            $ids = $this->manageableEventIds();
            if ($ids !== null && ! in_array($eventId, $ids, true)) {
                throw ForbiddenException::forPageForbidden('Anda tidak berhak melihat laporan acara ini.');
            }
        }

        return ['event_id' => $eventId, 'from' => $date($this->request->getGet('from')), 'to' => $date($this->request->getGet('to'))];
    }

    private function eventOptions(): array
    {
        $ids = $this->manageableEventIds();
        $b   = db_connect()->table('events')->select('id, event_name, event_date')->where('deleted_at', null)->orderBy('event_date', 'DESC');
        if ($ids !== null) {
            $ids ? $b->whereIn('id', $ids) : $b->where('1 = 0', null, false);
        }

        return $b->get()->getResultArray();
    }
}
