<?php

namespace App\Controllers;

use App\Models\TicketCategoryModel;
use App\Services\TicketService;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Kategori tiket (FR-018 s/d FR-025): harga, kuota, periode penjualan, batas pembelian, status. */
class TicketController extends BaseController
{
    public function index(): string
    {
        $ids     = $this->manageableEventIds();
        $eventId = (int) $this->request->getGet('event_id');

        $tickets = new TicketCategoryModel();
        $tickets->select('ticket_categories.*, e.event_name, e.event_date')->join('events e', 'e.id = ticket_categories.event_id AND e.deleted_at IS NULL');
        if ($ids !== null) {
            $ids ? $tickets->whereIn('ticket_categories.event_id', $ids) : $tickets->where('1 = 0', null, false);
        }
        if ($eventId) {
            $tickets->where('ticket_categories.event_id', $eventId);
        }

        $rows = $tickets->orderBy('e.event_date', 'DESC')->orderBy('ticket_categories.price')->paginate($this->perPage(), 'tickets');
        foreach ($rows as &$r) {
            $r['available']  = TicketService::available($r);
            $r['sale_state'] = TicketService::saleState($r);
        }

        return view('admin/tickets/index', [
            'title'    => 'Kategori Tiket',
            'tickets'  => $rows,
            'pager'    => $tickets->pager,
            'events'   => $this->eventOptions(),
            'event_id' => $eventId,
        ]);
    }

    public function new(): string
    {
        $event = $this->findManageableEvent((int) $this->request->getGet('event_id'));

        return view('admin/tickets/form', ['title' => 'Tambah Kategori Tiket', 'event' => $event, 'ticket' => null]);
    }

    public function create()
    {
        $event = $this->findManageableEvent((int) $this->request->getPost('event_id'));

        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($err = $this->periodError()) {
            return $this->backWithErrors($err);
        }

        $id = (new TicketCategoryModel())->insert($this->payload() + ['event_id' => $event['id'], 'reserved_qty' => 0, 'sold_qty' => 0]);
        log_activity('ticket_create', 'Membuat kategori tiket #' . $id . ' pada acara #' . $event['id']);

        return redirect()->to('/admin/events/' . $event['id'])->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function show($id = null)
    {
        return redirect()->to('/admin/tickets/' . (int) $id . '/edit');
    }

    public function edit($id = null): string
    {
        [$ticket, $event] = $this->findTicket((int) $id);

        return view('admin/tickets/form', ['title' => 'Ubah Kategori Tiket', 'event' => $event, 'ticket' => $ticket]);
    }

    public function update($id = null)
    {
        [$ticket, $event] = $this->findTicket((int) $id);

        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($err = $this->periodError()) {
            return $this->backWithErrors($err);
        }

        // Kuota tidak boleh di bawah stok yang sudah dipesan/terjual. Dikunci agar tidak balapan dengan booking.
        $db = db_connect();
        $db->transBegin();

        try {
            $locked = $db->query('SELECT reserved_qty, sold_qty FROM ticket_categories WHERE id = ? FOR UPDATE', [$ticket['id']])->getRowArray();
            $quota  = (int) $this->request->getPost('quota');
            $used   = (int) $locked['reserved_qty'] + (int) $locked['sold_qty'];
            if ($quota < $used) {
                $db->transRollback();

                return $this->backWithErrors("Kuota tidak boleh kurang dari {$used} (sudah dipesan/terjual).");
            }
            (new TicketCategoryModel())->update($ticket['id'], $this->payload());
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }
        log_activity('ticket_update', 'Mengubah kategori tiket #' . $ticket['id']);

        return redirect()->to('/admin/events/' . $event['id'])->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    /** Kategori yang sudah pernah terjual hanya dinonaktifkan; yang belum, dihapus (soft delete). */
    public function delete($id = null)
    {
        [$ticket, $event] = $this->findTicket((int) $id);

        if ((int) $ticket['reserved_qty'] > 0) {
            return $this->backWithErrors('Masih ada tiket yang direservasi pelanggan. Coba lagi setelah masa bayar berakhir.');
        }

        $model = new TicketCategoryModel();
        if ((int) $ticket['sold_qty'] > 0) {
            $model->update($ticket['id'], ['status' => 'inactive']);
            $msg = 'Tiket sudah pernah terjual, sehingga hanya dinonaktifkan.';
        } else {
            $model->delete($ticket['id']);
            $msg = 'Kategori tiket berhasil dihapus.';
        }
        log_activity('ticket_delete', 'Menghapus/menonaktifkan kategori tiket #' . $ticket['id']);

        return redirect()->to('/admin/events/' . $event['id'])->with('success', $msg);
    }

    // ---------------------------------------------------------------- privat

    /** @return array{0:array,1:array} [tiket, acara] */
    private function findTicket(int $id): array
    {
        $ticket = (new TicketCategoryModel())->find($id);
        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Kategori tiket tidak ditemukan.');
        }

        return [$ticket, $this->findManageableEvent((int) $ticket['event_id'])];
    }

    private function eventOptions(): array
    {
        $ids = $this->manageableEventIds();
        $b   = db_connect()->table('events')->select('id, event_name')->where('deleted_at', null)->orderBy('event_date', 'DESC');
        if ($ids !== null) {
            $ids ? $b->whereIn('id', $ids) : $b->where('1 = 0', null, false);
        }

        return $b->get()->getResultArray();
    }

    private function rules(): array
    {
        $dt = 'permit_empty|regex_match[/^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}$/]';

        return [
            'ticket_name'   => ['label' => 'Nama tiket', 'rules' => 'required|min_length[2]|max_length[100]'],
            'price'         => ['label' => 'Harga', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100000000]'],
            'quota'         => ['label' => 'Kuota', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[1000000]'],
            'max_per_order' => ['label' => 'Maks. pembelian', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[50]'],
            'sale_start'    => ['label' => 'Mulai penjualan', 'rules' => $dt],
            'sale_end'      => ['label' => 'Akhir penjualan', 'rules' => $dt],
            'status'        => ['label' => 'Status', 'rules' => 'required|in_list[active,inactive]'],
        ];
    }

    private function periodError(): ?string
    {
        $s = $this->dt('sale_start');
        $e = $this->dt('sale_end');

        return ($s && $e && $e <= $s) ? 'Akhir penjualan harus setelah mulai penjualan.' : null;
    }

    private function dt(string $field): ?string
    {
        $v = trim((string) $this->request->getPost($field));

        return $v === '' ? null : str_replace('T', ' ', $v) . ':00';
    }

    private function payload(): array
    {
        return [
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $this->dt('sale_start'),
            'sale_end'      => $this->dt('sale_end'),
            'status'        => (string) $this->request->getPost('status'),
        ];
    }
}
