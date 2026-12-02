<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Pesanan dan item-itemnya.
 * Nama & harga produk disalin ke order_items, supaya riwayat pesanan tidak berubah
 * walaupun produknya nanti diedit atau dihapus.
 */
class CreateOrdersTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'INT', 'unsigned' => true],
            'invoice'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'recipient_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'            => ['type' => 'VARCHAR', 'constraint' => 20],
            'shipping_address' => ['type' => 'TEXT'],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'total'            => ['type' => 'INT', 'unsigned' => true],
            'status'           => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'paid', 'shipped', 'completed', 'cancelled'],
                'default'    => 'pending',
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('invoice');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders');

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'     => ['type' => 'INT', 'unsigned' => true],
            'product_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'price'        => ['type' => 'INT', 'unsigned' => true],
            'qty'          => ['type' => 'INT', 'unsigned' => true],
            'subtotal'     => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('order_items');
    }

    public function down(): void
    {
        $this->forge->dropTable('order_items');
        $this->forge->dropTable('orders');
    }
}
