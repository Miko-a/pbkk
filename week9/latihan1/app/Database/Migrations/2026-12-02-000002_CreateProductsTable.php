<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * PBKK 2-5: tabel produk (toko buah) untuk latihan CRUD.
 */
class CreateProductsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'price'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'default.svg'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('product_id');
        $this->forge->createTable('products');
    }

    public function down(): void
    {
        $this->forge->dropTable('products');
    }
}
