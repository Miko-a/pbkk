<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * KRS = kelas yang diambil mahasiswa, sekaligus tempat menyimpan nilainya.
 */
class CreateKrsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id' => ['type' => 'INT', 'unsigned' => true],
            'kelas_id'     => ['type' => 'INT', 'unsigned' => true],
            'nilai_angka'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_huruf'  => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['mahasiswa_id', 'kelas_id']);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        // RESTRICT: kelas yang sudah ada pesertanya tidak bisa dihapus.
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('krs');
    }

    public function down(): void
    {
        $this->forge->dropTable('krs');
    }
}
