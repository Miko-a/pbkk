<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'     => ['type' => 'INT', 'unsigned' => true],
            'amount'       => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'bank_name'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'account_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'proof_image'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'       => ['type' => 'ENUM', 'constraint' => ['waiting', 'verified', 'rejected'], 'default' => 'waiting'],
            'note'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'verified_by'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'verified_at'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('payments', false, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('payments', true);
    }
}
