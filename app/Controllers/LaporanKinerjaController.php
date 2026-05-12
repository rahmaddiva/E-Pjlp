<?php

namespace App\Controllers;

use App\Models\LaporanKinerjaModel;
use App\Models\SysSettingsModel;
use App\Models\PermohonanDispensasiModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * LaporanKinerjaController
 * Controller untuk PJLP mengelola laporan kinerja harian.
 * Fitur: index, getData (server-side + filter), simpan, hapus, cetakPdf.
 */
class LaporanKinerjaController extends BaseController
{
    protected $laporanModel;
    protected $settingsModel;
    protected $dispensasiModel;

    public function __construct()
    {
        $this->laporanModel    = new LaporanKinerjaModel();
        $this->settingsModel   = new SysSettingsModel();
        $this->dispensasiModel = new PermohonanDispensasiModel();
        helper('text');
    }

    /**
     * Halaman utama Laporan Kinerja PJLP.
     */
    public function index()
    {
        $cutoffSetting = $this->settingsModel->where('key', 'tgl_cutoff')->first();
        $tglCutoff = $cutoffSetting ? (int) $cutoffSetting->value : 25;
        $today = (int) date('d');
        $isCutoffLocked = $today > $tglCutoff;

        $userId = $this->session->get('user_id');
        $bulanIni = date('Y-m');
        $dispensasiAktif = $this->dispensasiModel
            ->where('user_id', $userId)
            ->where('bulan_tahun', $bulanIni)
            ->where('status', 'disetujui')
            ->where('batas_waktu_buka >', date('Y-m-d H:i:s'))
            ->first();

        $data = [
            'title'           => 'Laporan Kinerja',
            'pageTitle'       => 'Laporan Kinerja',
            'isCutoffLocked'  => $isCutoffLocked,
            'dispensasiAktif' => $dispensasiAktif,
            'tglCutoff'       => $tglCutoff,
            'canInput'        => !$isCutoffLocked || $dispensasiAktif,
        ];

        return view('laporan_kinerja/index', $data);
    }

    /**
     * DataTables Server-Side: Ambil data laporan kinerja milik user yang login.
     * Support filter: bulan, tahun, status.
     */
    public function getData()
    {
        $request = $this->request;
        $userId  = $this->session->get('user_id');
        $db = \Config\Database::connect();

        $draw   = (int) $request->getGet('draw');
        $start  = (int) $request->getGet('start');
        $length = (int) $request->getGet('length');
        $search = $request->getGet('search')['value'] ?? '';

        // Filter parameters
        $filterBulan  = $request->getGet('filter_bulan') ?? '';
        $filterTahun  = $request->getGet('filter_tahun') ?? '';
        $filterStatus = $request->getGet('filter_status') ?? '';

        $columns = ['id', 'tanggal', 'deskripsi_kegiatan', 'status_paraf', 'catatan_verifikator', 'created_at'];
        $orderCol = $columns[(int) ($request->getGet('order')[0]['column'] ?? 1)] ?? 'tanggal';
        $orderDir = $request->getGet('order')[0]['dir'] ?? 'DESC';

        // --- Total Records (tanpa filter) ---
        $totalRecords = $db->table('laporan_kinerja')
            ->where('user_id', $userId)
            ->countAllResults();

        // --- Helper: apply common filters ---
        $applyFilters = function ($builder) use ($userId, $filterBulan, $filterTahun, $filterStatus, $search) {
            $builder->where('user_id', $userId);

            if (!empty($filterBulan) && !empty($filterTahun)) {
                $builder->where('MONTH(tanggal)', (int) $filterBulan)
                    ->where('YEAR(tanggal)', (int) $filterTahun);
            } elseif (!empty($filterTahun)) {
                $builder->where('YEAR(tanggal)', (int) $filterTahun);
            } elseif (!empty($filterBulan)) {
                $builder->where('MONTH(tanggal)', (int) $filterBulan);
            }

            if (!empty($filterStatus)) {
                $builder->where('status_paraf', $filterStatus);
            }

            if (!empty($search)) {
                $builder->groupStart()
                    ->like('deskripsi_kegiatan', $search)
                    ->orLike('tanggal', $search)
                    ->orLike('status_paraf', $search)
                    ->orLike('catatan_verifikator', $search)
                    ->groupEnd();
            }

            return $builder;
        };

        // --- Filtered Records ---
        $filterBuilder = $applyFilters($db->table('laporan_kinerja'));
        $filteredRecords = $filterBuilder->countAllResults(false);

        // --- Data ---
        $dataBuilder = $applyFilters($db->table('laporan_kinerja'));
        $data = $dataBuilder->orderBy($orderCol, $orderDir)
            ->limit($length, $start)
            ->get()->getResult();

        $result = [];
        foreach ($data as $i => $row) {
            $badgeClass = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger'];
            $status = $row->status_paraf ?? 'menunggu';
            $badge = '<span class="badge badge-' . ($badgeClass[$status] ?? 'secondary') . '">' . ucfirst($status) . '</span>';

            $foto = '-';
            if (!empty($row->foto_dukung)) {
                $foto = '<a href="' . base_url('uploads/laporan/' . $row->foto_dukung) . '" target="_blank" class="btn btn-xs btn-outline-info"><i class="fas fa-image mr-1"></i>Lihat</a>';
            }

            $aksi = '';
            if ($status === 'menunggu') {
                $aksi = '<button class="btn btn-xs btn-outline-danger btn-hapus" data-id="' . $row->id . '" title="Hapus"><i class="fas fa-trash-alt"></i></button>';
            }

            // Format hari
            $hari = $this->getNamaHari(date('w', strtotime($row->tanggal)));

            $result[] = [
                'no'          => $start + $i + 1,
                'tanggal'     => $hari . ', ' . date('d/m/Y', strtotime($row->tanggal)),
                'deskripsi'   => esc(character_limiter($row->deskripsi_kegiatan, 60)),
                'foto'        => $foto,
                'status'      => $badge,
                'catatan'     => esc($row->catatan_verifikator ?? '-'),
                'aksi'        => $aksi,
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data'            => $result,
        ]);
    }

    /**
     * Simpan laporan kinerja baru.
     */
    public function simpan()
    {
        $rules = [
            'tanggal'            => 'required|valid_date',
            'deskripsi_kegiatan' => 'required|min_length[10]',
            'foto_dukung'        => 'permit_empty|uploaded[foto_dukung]|max_size[foto_dukung,2048]|is_image[foto_dukung]|mime_in[foto_dukung,image/jpg,image/jpeg,image/png,image/gif,image/webp,image/bmp,image/x-ms-bmp]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
                'csrf'    => csrf_hash(),
            ]);
        }

        $tanggal = $this->request->getPost('tanggal');
        $userId  = $this->session->get('user_id');

        // === VALIDASI BISNIS ===
        $dayOfWeek = (int) date('w', strtotime($tanggal));
        if ($dayOfWeek === 0 || $dayOfWeek === 6) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tidak dapat menginput laporan pada hari Sabtu atau Minggu.',
                'csrf'    => csrf_hash(),
            ]);
        }

        if (strtotime($tanggal) > strtotime(date('Y-m-d'))) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tidak dapat menginput laporan untuk tanggal di masa depan.',
                'csrf'    => csrf_hash(),
            ]);
        }

        // Cek cut-off
        $cutoffSetting = $this->settingsModel->where('key', 'tgl_cutoff')->first();
        $tglCutoff = $cutoffSetting ? (int) $cutoffSetting->value : 25;
        $today = (int) date('d');

        if ($today > $tglCutoff) {
            $bulanIni = date('Y-m');
            $dispensasi = $this->dispensasiModel
                ->where('user_id', $userId)
                ->where('bulan_tahun', $bulanIni)
                ->where('status', 'disetujui')
                ->where('batas_waktu_buka >', date('Y-m-d H:i:s'))
                ->first();

            if (!$dispensasi) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Periode input sudah ditutup (cut-off tanggal ' . $tglCutoff . '). Ajukan dispensasi untuk membuka kembali.',
                    'csrf'    => csrf_hash(),
                ]);
            }
        }

        // === UPLOAD FOTO (konversi ke WebP) ===
        $namaFoto = '';
        $foto = $this->request->getFile('foto_dukung');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/laporan';

            // Pastikan direktori upload ada
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Generate nama file WebP
            $baseName  = bin2hex(random_bytes(16));
            $namaFoto  = $baseName . '.webp';
            $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $namaFoto;

            // Konversi ke WebP menggunakan GD
            $converted = false;
            if (function_exists('imagewebp')) {
                $mime = $foto->getMimeType();
                $sourceImage = null;

                switch ($mime) {
                    case 'image/jpeg':
                    case 'image/jpg':
                        $sourceImage = @imagecreatefromjpeg($foto->getTempName());
                        break;
                    case 'image/png':
                        $sourceImage = @imagecreatefrompng($foto->getTempName());
                        // Pertahankan transparansi
                        if ($sourceImage) {
                            imagepalettetotruecolor($sourceImage);
                            imagealphablending($sourceImage, true);
                            imagesavealpha($sourceImage, true);
                        }
                        break;
                    case 'image/gif':
                        $sourceImage = @imagecreatefromgif($foto->getTempName());
                        break;
                    case 'image/bmp':
                    case 'image/x-ms-bmp':
                        $sourceImage = @imagecreatefrombmp($foto->getTempName());
                        break;
                    case 'image/webp':
                        // Sudah WebP, langsung pindahkan
                        $foto->move($uploadDir, $namaFoto);
                        $converted = true;
                        break;
                }

                if ($sourceImage) {
                    // Konversi ke WebP dengan kualitas 80 (keseimbangan ukuran & kualitas)
                    $converted = imagewebp($sourceImage, $targetPath, 80);
                    imagedestroy($sourceImage);
                }
            }

            // Fallback: jika konversi gagal, simpan file asli
            if (!$converted) {
                $namaFoto = $foto->getRandomName();
                $foto->move($uploadDir, $namaFoto);
            }
        }

        // === SIMPAN DATA ===
        $this->laporanModel->save([
            'user_id'            => $userId,
            'tanggal'            => $tanggal,
            'deskripsi_kegiatan' => $this->request->getPost('deskripsi_kegiatan'),
            'foto_dukung'        => $namaFoto,
            'status_paraf'       => 'menunggu',
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Laporan kinerja berhasil disimpan.',
            'csrf'    => csrf_hash(),
        ]);
    }

    /**
     * Hapus laporan kinerja (hanya yang berstatus 'menunggu').
     */
    public function hapus($id)
    {
        $userId = $this->session->get('user_id');

        $laporan = $this->laporanModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->where('status_paraf', 'menunggu')
            ->first();

        if (!$laporan) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Laporan tidak ditemukan atau tidak dapat dihapus.',
            ]);
        }

        if (!empty($laporan->foto_dukung)) {
            $path = FCPATH . 'uploads/laporan/' . $laporan->foto_dukung;
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->laporanModel->delete($id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Laporan berhasil dihapus.',
        ]);
    }

    /**
     * Cetak laporan kinerja dalam format PDF.
     * Format: tabel dengan kolom No, Hari/Tanggal, Kegiatan Harian, Data Dukung, Paraf.
     */
    public function cetakPdf()
    {
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $tglDari = $this->request->getGet('tgl_dari') ?? '';
        $tglSampai = $this->request->getGet('tgl_sampai') ?? '';

        $userId = $this->session->get('user_id');
        $db = \Config\Database::connect();

        // Ambil data user
        $user = $db->table('users')->where('id', $userId)->get()->getRow();

        // Ambil laporan sesuai periode yang dipilih (semua status)
        $builder = $db->table('laporan_kinerja')
            ->where('user_id', $userId);

        if (!empty($bulan)) {
            $builder->where('MONTH(tanggal)', (int) $bulan);
        }

        if (!empty($tahun)) {
            $builder->where('YEAR(tanggal)', (int) $tahun);
        }

        // Filter rentang tanggal berdiri sendiri, tidak bergantung pada bulan/tahun.
        if (!empty($tglDari)) {
            $builder->where('tanggal >=', $tglDari);
        }
        if (!empty($tglSampai)) {
            $builder->where('tanggal <=', $tglSampai);
        }

        $laporan = $builder->orderBy('tanggal', 'ASC')
            ->get()->getResult();

        $labelPeriode = $this->buildLabelPeriode($bulan, $tahun, $tglDari, $tglSampai);

        // Render HTML
        $html = view('laporan_kinerja/cetak_pdf', [
            'user'      => $user,
            'laporan'   => $laporan,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'namaBulan'    => !empty($bulan) ? $this->getNamaBulan((int) $bulan) : '',
            'labelPeriode' => $labelPeriode,
        ]);

        // Generate PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Kinerja_' . $user->nama_lengkap . '_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $labelPeriode) . '.pdf';
        $dompdf->stream($filename, ['Attachment' => false]);
        exit;
    }

    private function buildLabelPeriode($bulan, $tahun, $tglDari, $tglSampai)
    {
        if (!empty($tglDari) && !empty($tglSampai)) {
            return date('d-m-Y', strtotime($tglDari)) . ' s.d. ' . date('d-m-Y', strtotime($tglSampai));
        }

        if (!empty($tglDari)) {
            return 'Mulai ' . date('d-m-Y', strtotime($tglDari));
        }

        if (!empty($tglSampai)) {
            return 'Sampai ' . date('d-m-Y', strtotime($tglSampai));
        }

        if (!empty($bulan) && !empty($tahun)) {
            return $this->getNamaBulan((int) $bulan) . ' ' . $tahun;
        }

        if (!empty($bulan)) {
            return $this->getNamaBulan((int) $bulan);
        }

        if (!empty($tahun)) {
            return 'Tahun ' . $tahun;
        }

        return 'Semua Periode';
    }

    /**
     * Helper: nama hari Indonesia.
     */
    private function getNamaHari($dayIndex)
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        return $hari[$dayIndex] ?? '-';
    }

    /**
     * Helper: nama bulan Indonesia.
     */
    private function getNamaBulan($month)
    {
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        return $bulan[$month] ?? '-';
    }
}
