<?php

namespace Tests\Support;

/**
 * Pembuat data uji untuk tes yang memakai database (peran, pengguna, acara, tiket, booking).
 * Dipakai bersama DatabaseTestTrait; semua tabel sudah dimigrasi dan kosong di setiap tes.
 */
trait DomainFixtures
{
    /** Kunci HMAC yang sama dengan yang dipakai PaymentService (config Tiketin). */
    protected function secret(): string
    {
        return config('Tiketin')->gatewaySecret;
    }

    protected function role(string $name): int
    {
        $row = $this->db->table('roles')->where('role_name', $name)->get()->getRowArray();
        if ($row) {
            return (int) $row['id'];
        }
        $this->db->table('roles')->insert(['role_name' => $name]);

        return (int) $this->db->insertID();
    }

    protected function makeUser(string $role = 'customer', ?string $email = null): int
    {
        $email ??= $role . uniqid() . '@test.local';
        $this->db->table('users')->insert([
            'role_id' => $this->role($role), 'name' => ucfirst($role) . ' Uji', 'email' => $email,
            'password' => password_hash('Rahasia123', PASSWORD_DEFAULT), 'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    protected function makeEvent(int $organizerId, array $override = []): int
    {
        $this->db->table('event_categories')->insert(['category_name' => 'Kategori ' . uniqid()]);
        $catId = (int) $this->db->insertID();
        $this->db->table('events')->insert($override + [
            'organizer_id' => $organizerId, 'category_id' => $catId, 'event_name' => 'Acara Uji', 'slug' => 'acara-uji-' . uniqid(),
            'event_date' => date('Y-m-d', strtotime('+10 day')), 'start_time' => '10:00:00', 'venue' => 'Gedung Uji', 'status' => 'published',
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    protected function makeTicket(int $eventId, array $override = []): int
    {
        $this->db->table('ticket_categories')->insert($override + [
            'event_id' => $eventId, 'ticket_name' => 'Regular', 'price' => 100000, 'quota' => 10, 'reserved_qty' => 0, 'sold_qty' => 0,
            'max_per_order' => 5, 'sale_start' => null, 'sale_end' => null, 'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    /** @return array{0:int,1:int,2:int,3:int} [organizerId, customerId, eventId, ticketId] */
    protected function scenario(array $ticket = [], array $event = []): array
    {
        $org = $this->makeUser('organizer');
        $cus = $this->makeUser('customer');
        $ev  = $this->makeEvent($org, $event);
        $tc  = $this->makeTicket($ev, $ticket);

        return [$org, $cus, $ev, $tc];
    }

    protected function stock(int $ticketId): array
    {
        return $this->db->table('ticket_categories')->select('quota, reserved_qty, sold_qty')->where('id', $ticketId)->get()->getRowArray();
    }

    /** Membuat payment pending untuk sebuah booking, mengembalikan baris payment. */
    protected function makePayment(array $booking, string $method = 'qris'): array
    {
        return (new \App\Services\PaymentService())->create($booking['booking_code'], (int) $booking['user_id'], $method);
    }

    /** Callback gateway bertanda tangan. */
    protected function signedCallback(array $payment, string $bookingCode, array $override = []): array
    {
        $raw = json_encode($override + [
            'gateway_event_id' => 'evt_' . uniqid('', true), 'order_id' => $bookingCode, 'payment_reference' => $payment['payment_reference'],
            'status' => 'paid', 'amount' => (float) $payment['amount'], 'timestamp' => time(),
        ]);

        return [$raw, hash_hmac('sha256', $raw, $this->secret())];
    }
}
