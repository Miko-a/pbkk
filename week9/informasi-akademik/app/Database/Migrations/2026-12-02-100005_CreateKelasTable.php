<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Kelas = satu mata kuliah yang dibuka pada periode tertentu, diajar satu dosen.
 */
class CreateKelasTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'mata_kuliah_id' => ['type' => 'INT', 'unsigned' => true],
            'dosen_id'       => ['type' => 'INT', 'unsigned' => true],
            'nama_kelas'     => ['type' => 'VARCHAR', 'constraint' => 5],
            'tahun_ajaran'   => ['type' => 'VARCHAR', 'constraint' => 9],
            'semester'       => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap']],
            'hari'           => ['type' => 'ENUM', 'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']],
            'jam_mulai'      => ['type' => 'TIME'],
            'jam_selesai'    => ['type' => 'TIME'],
            'ruang'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'kuota'          => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 40],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['mata_kuliah_id', 'nama_kelas', 'tahun_ajaran', 'semester']);
        // RESTRICT: mata kuliah / dosen tidak bisa dihapus selama masih punya kelas.
        $this->forge->addForeignKey('mata_kuliah_id', 'mata_kuliah', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('kelas');
    }

    public function down(): void
    {
        $this->forge->dropTable('kelas');
    }
}
