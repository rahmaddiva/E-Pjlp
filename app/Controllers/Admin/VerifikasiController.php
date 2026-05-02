<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanKinerjaModel;
use App\Models\UserModel;

/**
 * VerifikasiController (Admin)
 * Controller untuk Verifikator meninjau dan memberikan paraf pada laporan kinerja PJLP.
 * 
 * UI: Card-based per pegawai PJLP, klik card untuk melihat detail laporan.
 * Fitur: filter nama, filter tanggal, batch approve.
 */
class VerifikasiController extends BaseController
{
    protected $laporanModel;
    protected $userModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanKinerjaModel();
        $this->userModel    = new UserModel();
        helper('text');
    }

    /**
     * Halaman utama verifikasi — menampilkan card per pegawai PJLP.
     * Card menunjukkan ringkasan: total laporan, menunggu, disetujui, ditolak.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        // Ambil daftar PJLP yang punya laporan
        $pjlpList = $db->table('users')
            ->select('users.id, users.nama_lengkap, users.foto_profil')
            ->where('users.role', 'pjlp')
            ->orderBy('users.nama_lengkap', 'ASC')
            ->get()->getResult();

        // Hitung statistik laporan per PJLP
        $bulanIni = date('Y-m');
        foreach ($pjlpList as &$pjlp) {
            $pjlp->total = $db->table('laporan_kinerja')
                ->where('user_id', $pjlp->id)
                ->like('tanggal', $bulanIni, 'after')
                ->countAllResults();

            $pjlp->menunggu = $db->table('laporan_kinerja')
                ->where('user_id', $pjlp->id)
                ->where('status_paraf', 'menunggu')
                ->like('tanggal', $bulanIni, 'after')
                ->countAllResults();

            $pjlp->disetujui = $db->table('laporan_kinerja')
                ->where('user_id', $pjlp->id)
                ->where('status_paraf', 'disetujui')
                ->like('tanggal', $bulanIni, 'after')
                ->countAllResults();

            $pjlp->ditolak = $db->table('laporan_kinerja')
                ->where('user_id', $pjlp->id)
                ->where('status_paraf', 'ditolak')
                ->like('tanggal', $bulanIni, 'after')
                ->countAllResults();
        }

        $data = [
            'title'     => 'Verifikasi Laporan',
            'pageTitle' => 'Verifikasi Laporan Kinerja',
            'pjlpList'  => $pjlpList,
            'bulanIni'  => $bulanIni,
        ];

        return view('admin/verifikasi/index', $data);
    }

    /**
     * Detail laporan per pegawai PJLP (AJAX).
     * Mengembalikan daftar laporan untuk ditampilkan di modal/panel detail.
     */
    public function detail($userId)
    {
        $db = \Config\Database::connect();

        $filterStatus = $this->request->getGet('status') ?? '';
        $filterTglDari = $this->request->getGet('tgl_dari') ?? '';
        $filterTglSampai = $this->request->getGet('tgl_sampai') ?? '';

        $builder = $db->table('laporan_kinerja')
            ->select('laporan_kinerja.*, users.nama_lengkap')
            ->join('users', 'users.id = laporan_kinerja.user_id', 'left')
            ->where('laporan_kinerja.user_id', $userId);

        if (!empty($filterStatus)) {
            $builder->where('laporan_kinerja.status_paraf', $filterStatus);
        }

        if (!empty($filterTglDari)) {
            $builder->where('laporan_kinerja.tanggal >=', $filterTglDari);
        }

        if (!empty($filterTglSampai)) {
            $builder->where('laporan_kinerja.tanggal <=', $filterTglSampai);
        }

        $data = $builder->orderBy('laporan_kinerja.tanggal', 'DESC')->get()->getResult();

        // Get user info
        $user = $db->table('users')->where('id', $userId)->get()->getRow();

        return $this->response->setJSON([
            'status' => 'success',
            'user'   => [
                'id'           => $user->id,
                'nama_lengkap' => $user->nama_lengkap,
            ],
            'data'   => $data,
        ]);
    }

    /**
     * Proses paraf (setujui/tolak) satu laporan kinerja.
     */
    public function paraf()
    {
        $id      = $this->request->getPost('id');
        $aksi    = $this->request->getPost('aksi');
        $catatan = $this->request->getPost('catatan') ?? '';

        if (!in_array($aksi, ['disetujui', 'ditolak'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Aksi tidak valid.']);
        }

        $laporan = $this->laporanModel->find($id);
        if (!$laporan) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Laporan tidak ditemukan.']);
        }

        $this->laporanModel->update($id, [
            'status_paraf'        => $aksi,
            'catatan_verifikator' => $catatan,
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Laporan berhasil ' . $aksi . '.',
        ]);
    }

    /**
     * Batch approve: Setujui beberapa laporan sekaligus.
     */
    public function batchApprove()
    {
        $ids     = $this->request->getPost('ids');
        $catatan = $this->request->getPost('catatan') ?? '';

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada laporan yang dipilih.']);
        }

        $updated = 0;
        foreach ($ids as $id) {
            $laporan = $this->laporanModel->find($id);
            if ($laporan && $laporan->status_paraf === 'menunggu') {
                $this->laporanModel->update($id, [
                    'status_paraf'        => 'disetujui',
                    'catatan_verifikator' => $catatan ?: 'Batch approved.',
                ]);
                $updated++;
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => $updated . ' laporan berhasil disetujui.',
        ]);
    }
}
