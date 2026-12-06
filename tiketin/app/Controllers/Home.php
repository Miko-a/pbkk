<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\BookingService;
use App\Services\QRCodeService;

class Home extends BaseController
{
    public function index(): string
    {
        (new BookingService())->expireOverdue(50); // bebaskan stok booking kedaluwarsa

        $events = (new EventModel())->publicListing()->orderBy('events.event_date')->orderBy('events.start_time')->findAll(6);

        $categories = db_connect()->query(
            "SELECT c.id, c.category_name, COUNT(e.id) AS total
               FROM event_categories c
               LEFT JOIN events e ON e.category_id = c.id AND e.deleted_at IS NULL AND e.status = 'published' AND e.event_date >= ?
              WHERE c.deleted_at IS NULL GROUP BY c.id, c.category_name ORDER BY c.category_name",
            [date('Y-m-d')]
        )->getResultArray();

        $agg = db_connect()->query(
            "SELECT COUNT(DISTINCT e.id) AS events,
                    COALESCE(SUM(GREATEST(t.quota - t.reserved_qty - t.sold_qty, 0)), 0) AS tickets
               FROM events e LEFT JOIN ticket_categories t ON t.event_id = e.id AND t.deleted_at IS NULL AND t.status = 'active'
              WHERE e.deleted_at IS NULL AND e.status = 'published' AND e.event_date >= ?",
            [date('Y-m-d')]
        )->getRowArray();

        return view('home', [
            'events'     => $events,
            'categories' => $categories,
            'title'      => 'Pesan Tiket Acara Favoritmu',
            'stats'      => ['events' => (int) $agg['events'], 'tickets' => (int) $agg['tickets'], 'categories' => count($categories)],
            'heroQr'     => (new QRCodeService())->dataUri('TIKETIN-CONTOH-E-TICKET'),
        ]);
    }
}
