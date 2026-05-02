<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder untuk membuat data sampel laporan kinerja dan permohonan dispensasi.
 * Data ini digunakan untuk pengujian tampilan DataTables dan fitur-fitur lainnya.
 * 
 * Jalankan: php spark db:seed SampleDataSeeder
 */
class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Ambil user PJLP yang ada
        $users = $this->db->table('users')->where('role', 'pjlp')->get()->getResult();

        if (empty($users)) {
            echo "⚠ Tidak ada user PJLP. Jalankan UserSeeder terlebih dahulu.\n";
            return;
        }

        $bulanIni = date('Y-m');
        $kegiatan = [
            'Melakukan pendataan keluarga penerima manfaat di wilayah kerja',
            'Menginput data administrasi kependudukan ke dalam sistem',
            'Melaksanakan sosialisasi program KB kepada masyarakat',
            'Menghadiri rapat koordinasi bulanan di kantor dinas',
            'Melakukan kunjungan rumah untuk pendampingan keluarga',
            'Menyusun laporan kegiatan bulanan untuk atasan',
            'Membantu pelaksanaan kegiatan posyandu di kelurahan',
            'Melakukan verifikasi data penerima bantuan sosial',
            'Mengikuti pelatihan peningkatan kapasitas SDM secara daring',
            'Menyelesaikan berkas administrasi pengajuan program',
            'Melaksanakan kegiatan bakti sosial di lingkungan masyarakat',
            'Melakukan koordinasi lintas sektor dengan puskesmas',
            'Mengarsipkan dokumen kegiatan bulan sebelumnya',
            'Memfasilitasi kegiatan konseling keluarga berencana',
            'Mengikuti apel pagi dan briefing di kantor dinas',
        ];

        $laporanData = [];
        $statusOptions = ['menunggu', 'disetujui', 'ditolak'];

        foreach ($users as $user) {
            // Buat 10-15 laporan per user untuk bulan ini
            $jumlah = rand(10, 15);
            $tanggalUsed = [];

            for ($i = 0; $i < $jumlah; $i++) {
                // Pilih tanggal acak di bulan ini (hanya hari kerja, sebelum hari ini)
                $maxDay = min((int) date('d'), 28);
                $day = rand(1, $maxDay);

                // Pastikan bukan Sabtu/Minggu
                $tanggal = $bulanIni . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                $dayOfWeek = (int) date('w', strtotime($tanggal));
                if ($dayOfWeek === 0 || $dayOfWeek === 6) continue;

                // Hindari duplikat tanggal per user
                if (in_array($tanggal, $tanggalUsed)) continue;
                $tanggalUsed[] = $tanggal;

                // Status acak: mayoritas menunggu (weighted random)
                $weighted = ['menunggu', 'menunggu', 'menunggu', 'disetujui', 'ditolak'];
                $status = $weighted[array_rand($weighted)];

                $catatan = null;
                if ($status === 'disetujui') {
                    $catatan = 'Laporan sudah sesuai, disetujui.';
                } elseif ($status === 'ditolak') {
                    $catatan = 'Foto dokumentasi kurang jelas, mohon upload ulang.';
                }

                $laporanData[] = [
                    'user_id'             => $user->id,
                    'tanggal'             => $tanggal,
                    'deskripsi_kegiatan'  => $kegiatan[array_rand($kegiatan)],
                    'foto_dukung'         => '', // Tidak ada foto sampel
                    'status_paraf'        => $status,
                    'catatan_verifikator' => $catatan,
                    'created_at'          => $tanggal . ' ' . sprintf('%02d:%02d:%02d', rand(7, 16), rand(0, 59), rand(0, 59)),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ];
            }
        }

        if (!empty($laporanData)) {
            $this->db->table('laporan_kinerja')->insertBatch($laporanData);
            echo '✓ SampleDataSeeder: ' . count($laporanData) . " laporan kinerja berhasil dibuat.\n";
        }

        // Buat 1-2 permohonan dispensasi sampel
        $dispensasiData = [];
        foreach ($users as $user) {
            $dispensasiData[] = [
                'user_id'          => $user->id,
                'bulan_tahun'      => $bulanIni,
                'alasan'           => 'Terlambat menginput laporan karena ada tugas dinas luar kota selama 3 hari.',
                'status'           => 'menunggu',
                'batas_waktu_buka' => null,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];
        }

        if (!empty($dispensasiData)) {
            $this->db->table('permohonan_dispensasi')->insertBatch($dispensasiData);
            echo '✓ SampleDataSeeder: ' . count($dispensasiData) . " permohonan dispensasi berhasil dibuat.\n";
        }
    }
}
