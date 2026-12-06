<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingItemsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'ticket_category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantity'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            // Snapshot harga saat transaksi dibuat (PRD 8.3).
            'unit_price' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'   => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            // JSON [{name,email}, ...]: data peserta, dipakai saat e-ticket diterbitkan.
            'attendees'  => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('booking_id');
        $this->forge->addKey('ticket_category_id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('booking_items', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('booking_items', true);
    }
}
