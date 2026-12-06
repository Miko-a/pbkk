<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Services\ReportService;

/** Dashboard statistik per role (FR-066, PRD 9.4). */
class DashboardController extends BaseController
{
    /** Admin (semua acara) dan Organizer (acara miliknya). */
    public function admin(): string
    {
        (new BookingService())->expireOverdue(100);

        return view('admin/dashboard', [
            'title' => 'Dashboard',
            'd'     => (new ReportService())->dashboard($this->manageableEventIds()),
        ]);
    }

    public function customer(): string
    {
        (new BookingService())->expireOverdue(100);
        $db  = db_connect();
        $uid = $this->userId();

        return view('customer/dashboard', [
            'title'    => 'Dashboard',
            'upcoming' => $db->query(
                "SELECT et.ticket_code, et.status, tc.ticket_name, e.event_name, e.event_date, e.start_time, e.venue, e.poster
                   FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN bookings b ON b.id = bi.booking_id
                   JOIN ticket_categories tc ON tc.id = bi.ticket_category_id JOIN events e ON e.id = b.event_id
                  WHERE b.user_id = ? AND b.status = 'paid' AND et.status = 'valid' AND e.event_date >= ?
                  ORDER BY e.event_date, e.start_time LIMIT 4",
                [$uid, date('Y-m-d')]
            )->getResultArray(),
            'pending' => $db->query(
                "SELECT b.booking_code, b.total_amount, b.expired_at, e.event_name FROM bookings b JOIN events e ON e.id = b.event_id
                  WHERE b.user_id = ? AND b.status = 'pending' ORDER BY b.id DESC",
                [$uid]
            )->getResultArray(),
            'recent' => $db->query(
                'SELECT b.booking_code, b.total_amount, b.status, b.booking_date, e.event_name FROM bookings b JOIN events e ON e.id = b.event_id WHERE b.user_id = ? ORDER BY b.id DESC LIMIT 5',
                [$uid]
            )->getResultArray(),
            'counts' => $db->query(
                "SELECT COUNT(*) AS bookings, COALESCE(SUM(b.status = 'paid'),0) AS paid FROM bookings b WHERE b.user_id = ?",
                [$uid]
            )->getRowArray(),
            'tickets' => (int) $db->query(
                "SELECT COUNT(*) AS n FROM e_tickets et JOIN booking_items bi ON bi.id = et.booking_item_id JOIN bookings b ON b.id = bi.booking_id WHERE b.user_id = ? AND b.status = 'paid' AND et.status = 'valid'",
                [$uid]
            )->getRowArray()['n'],
        ]);
    }
}
