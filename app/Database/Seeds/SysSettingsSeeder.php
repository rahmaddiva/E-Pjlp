<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder untuk mengisi pengaturan sistem default.
 * Menyimpan konfigurasi tgl_cutoff yang digunakan untuk menentukan
 * batas waktu input laporan kinerja oleh PJLP setiap bulannya.
 * 
 * Jalankan: php spark db:seed SysSettingsSeeder
 */
class SysSettingsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'key'        => 'tgl_cutoff',
                'value'      => '25', // Default: tanggal 25 setiap bulan
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key'        => 'nama_instansi',
                'value'      => 'Dinas P3AP2KB Kabupaten Tanah Laut',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key'        => 'nama_aplikasi',
                'value'      => 'e-Kinerja PJLP',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('sys_settings')->insertBatch($data);

        echo "✓ SysSettingsSeeder: 3 pengaturan default berhasil dibuat.\n";
    }
}
