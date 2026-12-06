<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\BookingService;
use App\Services\TicketService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Acara. Bagian publik (catalog, detail) dan manajemen admin/organizer (FR-008 s/d FR-017).
 * Organizer hanya boleh mengelola acara miliknya (findManageableEvent).
 */
class EventController extends BaseController
{
    private const POSTER_DIR = 'uploads/posters';

    // ================================================================ PUBLIK

    public function catalog(): string
    {
        (new BookingService())->expireOverdue(50);

        $events = new EventModel();
        $events->publicListing();

        if ($q = trim((string) $this->request->getGet('q'))) {
            $events->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->orLike('events.description', $q)->groupEnd();
        }
        if ($cat = (int) $this->request->getGet('category')) {
            $events->where('events.category_id', $cat);
        }
        if ($from = $this->validDate($this->request->getGet('date'))) {
            $events->where('events.event_date >=', $from);
        }

        match ($this->request->getGet('sort')) {
            'price'  => $events->orderBy('min_price', 'ASC'),
            'newest' => $events->orderBy('events.id', 'DESC'),
            default  => $events->orderBy('events.event_date')->orderBy('events.start_time'),
        };

        return view('events/catalog', [
            'title'      => 'Jelajahi Acara',
            'events'     => $events->paginate(9, 'events'),
            'pager'      => $events->pager,
            'categories' => db_connect()->table('event_categories')->where('deleted_at', null)->orderBy('category_name')->get()->getResultArray(),
        ]);
    }

    public function detail(string $slug): string
    {
        (new BookingService())->expireOverdue(50);

        $event = (new EventModel())->where('slug', $slug)->first();
        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        // Acara yang belum terbit hanya bisa dipratinjau oleh admin / organizer pemiliknya.
        $preview = false;
        if ($event['status'] !== 'published') {
            $canPreview = $this->isAdmin() || ($this->role() === 'organizer' && (int) $event['organizer_id'] === $this->userId());
            if (! $canPreview) {
                throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
            }
            $preview = true;
        }

        $db = db_connect();

        return view('events/detail', [
            'title'     => $event['event_name'],
            'event'     => $event,
            'preview'   => $preview,
            'category'  => $db->table('event_categories')->where('id', $event['category_id'])->get()->getRowArray(),
            'organizer' => $db->table('users')->select('name')->where('id', $event['organizer_id'])->get()->getRowArray(),
            'tickets'   => (new TicketService())->categoriesForEvent((int) $event['id'], true),
            'past'      => $event['event_date'] < date('Y-m-d'),
        ]);
    }

    // ================================================================ ADMIN / ORGANIZER

    public function index(): string
    {
        $events = new EventModel();
        $events->select(
            "events.*, c.category_name, u.name AS organizer_name,
             (SELECT COALESCE(SUM(t.sold_qty),0) FROM ticket_categories t WHERE t.event_id = events.id AND t.deleted_at IS NULL) AS sold,
             (SELECT COALESCE(SUM(t.quota),0) FROM ticket_categories t WHERE t.event_id = events.id AND t.deleted_at IS NULL) AS quota",
            false
        )->join('event_categories c', 'c.id = events.category_id')->join('users u', 'u.id = events.organizer_id');

        if (! $this->isAdmin()) {
            $events->where('events.organizer_id', $this->userId());
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $events->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->groupEnd();
        }
        if (in_array($this->request->getGet('status'), ['draft', 'published', 'archived'], true)) {
            $events->where('events.status', $this->request->getGet('status'));
        }

        return view('admin/events/index', [
            'title'  => 'Data Acara',
            'events' => $events->orderBy('events.event_date', 'DESC')->orderBy('events.id', 'DESC')->paginate($this->perPage(), 'events'),
            'pager'  => $events->pager,
        ]);
    }

    public function new(): string
    {
        return view('admin/events/form', $this->formData('Tambah Acara', null));
    }

    public function create()
    {
        if (! $this->validate($this->rules(true))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($err = $this->timeError()) {
            return $this->backWithErrors($err);
        }

        $poster = $this->storePoster($errors);
        if ($errors) {
            return $this->backWithErrors($errors);
        }

        $events = new EventModel();
        $name   = trim((string) $this->request->getPost('event_name'));
        $id     = $events->insert($this->payload() + [
            'organizer_id' => $this->resolveOrganizer(),
            'slug'         => $events->uniqueSlug($name),
            'poster'       => $poster,
        ]);
        log_activity('event_create', 'Membuat acara #' . $id . ' "' . $name . '"');

        return redirect()->to('/admin/tickets/new?event_id=' . $id)->with('success', 'Acara berhasil dibuat. Sekarang tambahkan kategori tiket.');
    }

    public function show($id = null): string
    {
        $event = $this->findManageableEvent((int) $id);
        $db    = db_connect();

        return view('admin/events/show', [
            'title'     => $event['event_name'],
            'event'     => $event,
            'category'  => $db->table('event_categories')->where('id', $event['category_id'])->get()->getRowArray(),
            'organizer' => $db->table('users')->select('name, email')->where('id', $event['organizer_id'])->get()->getRowArray(),
            'tickets'   => (new TicketService())->categoriesForEvent((int) $event['id']),
            'officers'  => $db->query(
                'SELECT eo.id, eo.officer_id, eo.assigned_at, u.name, u.email FROM event_officers eo JOIN users u ON u.id = eo.officer_id WHERE eo.event_id = ? ORDER BY u.name',
                [$event['id']]
            )->getResultArray(),
            'candidates' => $db->query(
                "SELECT u.id, u.name, u.email FROM users u JOIN roles r ON r.id = u.role_id
                  WHERE r.role_name = 'officer' AND u.status = 'active' AND u.deleted_at IS NULL
                    AND u.id NOT IN (SELECT officer_id FROM event_officers WHERE event_id = ?) ORDER BY u.name",
                [$event['id']]
            )->getResultArray(),
            'stats' => $db->query(
                "SELECT COUNT(*) AS trx, COALESCE(SUM(total_amount),0) AS revenue FROM bookings WHERE event_id = ? AND status = 'paid'",
                [$event['id']]
            )->getRowArray(),
        ]);
    }

    public function edit($id = null): string
    {
        $event = $this->findManageableEvent((int) $id);

        return view('admin/events/form', $this->formData('Ubah Acara', $event));
    }

    public function update($id = null)
    {
        $event = $this->findManageableEvent((int) $id);

        if (! $this->validate($this->rules(false))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($err = $this->timeError()) {
            return $this->backWithErrors($err);
        }

        $poster = $this->storePoster($errors);
        if ($errors) {
            return $this->backWithErrors($errors);
        }

        $data = $this->payload();
        if ($this->isAdmin() && $this->request->getPost('organizer_id')) {
            $data['organizer_id'] = $this->resolveOrganizer();
        }
        if ($poster) {
            $data['poster'] = $poster;
            $this->deletePoster($event['poster']);
        }

        (new EventModel())->update($event['id'], $data);
        log_activity('event_update', 'Mengubah acara #' . $event['id']);

        return redirect()->to('/admin/events/' . $event['id'])->with('success', 'Acara berhasil diperbarui.');
    }

    /** Hapus: jika sudah punya transaksi -> diarsipkan; jika belum -> soft delete. */
    public function delete($id = null)
    {
        $event = $this->findManageableEvent((int) $id);
        $db    = db_connect();

        if ($db->table('bookings')->where('event_id', $event['id'])->countAllResults() > 0) {
            (new EventModel())->update($event['id'], ['status' => 'archived']);
            log_activity('event_archive', 'Mengarsipkan acara #' . $event['id']);

            return redirect()->to('/admin/events')->with('success', 'Acara sudah memiliki transaksi, sehingga diarsipkan (tidak dihapus).');
        }

        $db->table('ticket_categories')->where('event_id', $event['id'])->update(['deleted_at' => date('Y-m-d H:i:s')]);
        (new EventModel())->delete($event['id']);
        log_activity('event_delete', 'Menghapus acara #' . $event['id']);

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil dihapus.');
    }

    // ---------------------------------------------------------------- petugas acara

    public function assignOfficer($eventId = null)
    {
        $event = $this->findManageableEvent((int) $eventId);
        $uid   = (int) $this->request->getPost('officer_id');

        $officer = db_connect()->query(
            "SELECT u.id FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? AND r.role_name = 'officer' AND u.status = 'active' AND u.deleted_at IS NULL",
            [$uid]
        )->getRowArray();
        if (! $officer) {
            return $this->backWithErrors('Petugas tidak valid.');
        }

        $t = db_connect()->table('event_officers');
        if ($t->where(['event_id' => $event['id'], 'officer_id' => $uid])->countAllResults() === 0) {
            db_connect()->table('event_officers')->insert(['event_id' => $event['id'], 'officer_id' => $uid, 'assigned_at' => date('Y-m-d H:i:s')]);
            log_activity('officer_assign', 'Menugaskan petugas #' . $uid . ' ke acara #' . $event['id']);
        }

        return redirect()->to('/admin/events/' . $event['id'])->with('success', 'Petugas berhasil ditugaskan.');
    }

    public function removeOfficer($eventId = null, $officerId = null)
    {
        $event = $this->findManageableEvent((int) $eventId);
        db_connect()->table('event_officers')->where(['event_id' => $event['id'], 'officer_id' => (int) $officerId])->delete();
        log_activity('officer_remove', 'Mencabut petugas #' . (int) $officerId . ' dari acara #' . $event['id']);

        return redirect()->to('/admin/events/' . $event['id'])->with('success', 'Penugasan petugas dicabut.');
    }

    // ---------------------------------------------------------------- privat

    private function formData(string $title, ?array $event): array
    {
        $db = db_connect();

        return [
            'title'      => $title,
            'event'      => $event,
            'categories' => $db->table('event_categories')->where('deleted_at', null)->orderBy('category_name')->get()->getResultArray(),
            'organizers' => $this->isAdmin()
                ? $db->query("SELECT u.id, u.name FROM users u JOIN roles r ON r.id = u.role_id WHERE r.role_name IN ('organizer','admin') AND u.status = 'active' AND u.deleted_at IS NULL ORDER BY u.name")->getResultArray()
                : [],
        ];
    }

    private function rules(bool $creating): array
    {
        return [
            'event_name'  => ['label' => 'Nama acara', 'rules' => 'required|min_length[3]|max_length[200]'],
            'category_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[event_categories.id]'],
            'event_date'  => ['label' => 'Tanggal acara', 'rules' => 'required|valid_date[Y-m-d]'],
            'start_time'  => ['label' => 'Jam mulai', 'rules' => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]'],
            'end_time'    => ['label' => 'Jam selesai', 'rules' => 'permit_empty|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]'],
            'venue'       => ['label' => 'Lokasi', 'rules' => 'required|max_length[200]'],
            'address'     => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[255]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[5000]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[draft,published,archived]'],
        ];
    }

    /** Validasi lintas-field: tanggal acara baru tidak boleh lampau; jam selesai setelah jam mulai. */
    private function timeError(): ?string
    {
        $end = (string) $this->request->getPost('end_time');
        if ($end !== '' && $end <= (string) $this->request->getPost('start_time')) {
            return 'Jam selesai harus setelah jam mulai.';
        }

        return null;
    }

    private function payload(): array
    {
        $end = (string) $this->request->getPost('end_time');

        return [
            'event_name'  => trim((string) $this->request->getPost('event_name')),
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_date'  => (string) $this->request->getPost('event_date'),
            'start_time'  => (string) $this->request->getPost('start_time') . ':00',
            'end_time'    => $end !== '' ? $end . ':00' : null,
            'venue'       => trim((string) $this->request->getPost('venue')),
            'address'     => trim((string) $this->request->getPost('address')) ?: null,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'status'      => (string) $this->request->getPost('status'),
        ];
    }

    /** Admin boleh memilih organizer; organizer selalu dirinya sendiri. */
    private function resolveOrganizer(): int
    {
        if ($this->isAdmin() && ($oid = (int) $this->request->getPost('organizer_id'))) {
            $ok = db_connect()->query(
                "SELECT u.id FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? AND r.role_name IN ('organizer','admin') AND u.deleted_at IS NULL",
                [$oid]
            )->getRowArray();
            if ($ok) {
                return $oid;
            }
        }

        return $this->userId();
    }

    /**
     * Simpan poster (PRD 7.3): validasi MIME nyata + ukuran, nama acak, di luar eksekusi PHP.
     *
     * @param list<string>|null $errors
     */
    private function storePoster(&$errors): ?string
    {
        $errors = [];
        /** @var UploadedFile|null $file */
        $file = $this->request->getFile('poster');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $ok = $this->validate([
            'poster' => ['label' => 'Poster', 'rules' => 'uploaded[poster]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|max_size[poster,2048]'],
        ]);
        if (! $ok) {
            $errors = array_values($this->validator->getErrors());

            return null;
        }

        $dir = FCPATH . self::POSTER_DIR;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = $file->getRandomName();
        $file->move($dir, $name);

        return $name;
    }

    private function deletePoster(?string $name): void
    {
        if ($name && is_file($f = FCPATH . self::POSTER_DIR . '/' . basename($name))) {
            @unlink($f);
        }
    }

    private function validDate($value): ?string
    {
        $d = \DateTime::createFromFormat('Y-m-d', (string) $value);

        return $d && $d->format('Y-m-d') === $value ? $value : null;
    }
}
