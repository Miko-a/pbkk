<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Exceptions\ForbiddenException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Dasar semua controller TIKETIN. Logika bisnis ada di app/Services;
 * controller hanya menangani request, otorisasi, validasi, dan respons.
 */
abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    protected \Config\Tiketin $cfg;

    /** @return void */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->cfg = config('Tiketin');
    }

    // ------------------------------------------------------------ Sesi / role

    protected function userId(): int
    {
        return (int) session()->get('user_id');
    }

    protected function role(): string
    {
        return (string) session()->get('role');
    }

    protected function isAdmin(): bool
    {
        return $this->role() === 'admin';
    }

    // ------------------------------------------------------------ Otorisasi data

    /**
     * ID acara yang boleh dikelola pengguna saat ini.
     * null = semua acara (admin). Organizer = acara miliknya. Officer = acara yang ditugaskan.
     *
     * @return list<int>|null
     */
    protected function manageableEventIds(): ?array
    {
        $db = db_connect();

        return match ($this->role()) {
            'admin'     => null,
            'organizer' => array_map('intval', array_column(
                $db->table('events')->select('id')->where('organizer_id', $this->userId())->where('deleted_at', null)->get()->getResultArray(),
                'id'
            )),
            'officer' => array_map('intval', array_column(
                $db->table('event_officers')->select('event_id')->where('officer_id', $this->userId())->get()->getResultArray(),
                'event_id'
            )),
            default => [],
        };
    }

    /** Memuat acara dan memastikan pengguna berhak mengelolanya (admin / organizer pemilik). */
    protected function findManageableEvent(int $id): array
    {
        $event = model('EventModel')->find($id);
        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }
        if (! $this->isAdmin() && ! ($this->role() === 'organizer' && (int) $event['organizer_id'] === $this->userId())) {
            throw ForbiddenException::forPageForbidden('Anda tidak berhak mengelola acara ini.');
        }

        return $event;
    }

    // ------------------------------------------------------------ Respons

    /** Respons JSON. Menyertakan token CSRF terbaru agar AJAX berikutnya tetap valid. */
    protected function json(array $data, int $status = 200): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON($data + ['csrf' => csrf_hash()]);
    }

    protected function backWithErrors(array|string $errors)
    {
        return redirect()->back()->withInput()->with('errors', (array) $errors);
    }

    protected function perPage(): int
    {
        return $this->cfg->perPage;
    }
}
