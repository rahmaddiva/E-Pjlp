<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder untuk membuat akun default.
 * Password di-hash menggunakan password_hash() dengan algoritma BCRYPT.
 * 
 * Jalankan: php spark db:seed UserSeeder
 */
class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Akun Admin / Verifikator
            [
                'nama_lengkap' => 'Administrator',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_BCRYPT),
                'role'         => 'verifikator',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Akun Pegawai PJLP 1
            [
                'nama_lengkap' => 'Pegawai PJLP Satu',
                'username'     => 'pjlp1',
                'password'     => password_hash('pjlp123', PASSWORD_BCRYPT),
                'role'         => 'pjlp',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Akun Pegawai PJLP 2
            [
                'nama_lengkap' => 'Pegawai PJLP Dua',
                'username'     => 'pjlp2',
                'password'     => password_hash('pjlp123', PASSWORD_BCRYPT),
                'role'         => 'pjlp',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        // Masukkan data ke tabel users
        $this->db->table('users')->insertBatch($data);

        echo "✓ UserSeeder: 3 akun berhasil dibuat (1 admin + 2 pjlp).\n";
    }
}
