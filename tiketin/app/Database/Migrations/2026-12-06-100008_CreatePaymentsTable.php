<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'payment_status'    => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'failed', 'expired', 'refunded'], 'default' => 'pending'],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('payment_reference');
        $this->forge->addKey('booking_id');
        $this->forge->addKey('payment_status');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'RESTRICT', 'RESTRICT');

        $this->forge->createTable('payments', true, ['ENGINE' => 'InnoDB']);

        // PRD 8.3: satu booking boleh punya banyak percobaan bayar, tetapi hanya SATU yang sukses.
        // Dipaksakan di level database: kolom turunan bernilai booking_id hanya saat status 'paid',
        // dan unique index mengabaikan NULL.
        $this->db->query("ALTER TABLE payments
            ADD COLUMN paid_booking_id INT UNSIGNED GENERATED ALWAYS AS (IF(payment_status = 'paid', booking_id, NULL)) STORED,
            ADD UNIQUE KEY uq_payments_one_paid_per_booking (paid_booking_id)");
    }

    public function down(): void
    {
        $this->forge->dropTable('payments', true);
    }
}
