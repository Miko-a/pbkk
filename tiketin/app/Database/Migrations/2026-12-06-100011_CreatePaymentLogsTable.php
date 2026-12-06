<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            // Nullable: callback dengan signature tidak valid / referensi tidak dikenal tetap dicatat.
            'payment_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'gateway_event_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'payload'          => ['type' => 'LONGTEXT', 'null' => true],
            'signature_valid'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'processed_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('gateway_event_id');
        $this->forge->addKey('payment_id');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'CASCADE', 'SET NULL');

        $this->forge->createTable('payment_logs', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('payment_logs', true);
    }
}
