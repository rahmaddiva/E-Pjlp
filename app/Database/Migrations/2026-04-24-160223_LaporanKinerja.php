<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LaporanKinerja extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'deskripsi_kegiatan' => [
                'type' => 'TEXT',
            ],
            'foto_dukung' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'status_paraf' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu', 'disetujui', 'ditolak'],
                'default'    => 'menunggu',
            ],
            'catatan_verifikator' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        // Menambahkan Foreign Key (Pastikan engine InnoDB)
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('laporan_kinerja');
    }

    public function down()
    {
        $this->forge->dropTable('laporan_kinerja');
    }
}
