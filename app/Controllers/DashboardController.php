<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LaporanKinerjaModel;
use App\Models\SysSettingsModel;
use App\Models\PermohonanDispensasiModel;

/**
 * DashboardController
 * Menampilkan halaman dashboard sesuai role user (verifikator atau pjlp).
 * Menyiapkan data statistik dari model-model terkait.
 */
class DashboardController extends BaseController
{
    protected $userModel;
    protected $laporanModel;
    protected $settingsModel;
    protected $dispensasiModel;

    public function __construct()
    {
        $this->userModel      = new UserModel();
        $this->laporanModel   = new LaporanKinerjaModel();
        $this->settingsModel  = new SysSettingsModel();
        $this->dispensasiModel = new PermohonanDispensasiModel();

        // Memuat helper text untuk fungsi character_limiter()
        helper('text');
    }

    /**
     * Halaman utama Dashboard.
     * Mengarahkan ke dashboard yang sesuai berdasarkan role user.
     */
    public function index()
    {
        $role = $this->session->get('role');

        if ($role === 'verifikator') {
            return $this->dashboardVerifikator();
        }

        return $this->dashboardPjlp();
    }

    /**
     * Dashboard untuk role Verifikator (Admin).
     * Menampilkan statistik keseluruhan: total PJLP, laporan menunggu, disetujui, dispensasi.
     */
    private function dashboardVerifikator()
    {
        // Ambil bulan dan tahun saat ini untuk filter
        $bulanIni = date('Y-m');

        // Total PJLP terdaftar
        $totalPjlp = $this->userModel->where('role', 'pjlp')->countAllResults();

        // Laporan dengan status 'menunggu' (semua bulan)
        $laporanMenunggu = $this->laporanModel->where('status_paraf', 'menunggu')->countAllResults();

        // Laporan disetujui bulan ini
        $laporanDisetujui = $this->laporanModel
            ->where('status_paraf', 'disetujui')
            ->like('tanggal', $bulanIni, 'after')
            ->countAllResults();

        // Laporan ditolak bulan ini
        $laporanDitolak = $this->laporanModel
            ->where('status_paraf', 'ditolak')
            ->like('tanggal', $bulanIni, 'after')
            ->countAllResults();

        // Permohonan dispensasi yang menunggu
        $dispensasiMenunggu = $this->dispensasiModel->where('status', 'menunggu')->countAllResults();

        // Ambil tanggal cut-off dari sys_settings
        $cutoffSetting = $this->settingsModel->where('key', 'tgl_cutoff')->first();
        $tglCutoff = $cutoffSetting ? $cutoffSetting->value : '25';

        // 5 laporan terbaru yang menunggu verifikasi (JOIN dengan tabel users untuk nama)
        $laporanTerbaru = $this->laporanModel
            ->select('laporan_kinerja.*, users.nama_lengkap')
            ->join('users', 'users.id = laporan_kinerja.user_id', 'left')
            ->where('laporan_kinerja.status_paraf', 'menunggu')
            ->orderBy('laporan_kinerja.created_at', 'DESC')
            ->limit(5)
            ->find();

        $data = [
            'title'              => 'Dashboard Admin',
            'pageTitle'          => 'Dashboard Verifikator',
            'totalPjlp'          => $totalPjlp,
            'laporanMenunggu'    => $laporanMenunggu,
            'laporanDisetujui'   => $laporanDisetujui,
            'laporanDitolak'     => $laporanDitolak,
            'dispensasiMenunggu' => $dispensasiMenunggu,
            'tglCutoff'          => $tglCutoff,
            'laporanTerbaru'     => $laporanTerbaru,
        ];

        return view('dashboard/index', $data);
    }

    /**
     * Dashboard untuk role PJLP (Pegawai).
     * Menampilkan statistik personal: laporan sendiri, status cut-off, dispensasi aktif.
     */
    private function dashboardPjlp()
    {
        $userId = $this->session->get('user_id');
        $bulanIni = date('Y-m');

        // Total laporan bulan ini milik user
        $totalLaporan = $this->laporanModel
            ->where('user_id', $userId)
            ->like('tanggal', $bulanIni, 'after')
            ->countAllResults();

        // Laporan disetujui bulan ini
        $laporanDisetujui = $this->laporanModel
            ->where('user_id', $userId)
            ->where('status_paraf', 'disetujui')
            ->like('tanggal', $bulanIni, 'after')
            ->countAllResults();

        // Laporan ditolak bulan ini
        $laporanDitolak = $this->laporanModel
            ->where('user_id', $userId)
            ->where('status_paraf', 'ditolak')
            ->like('tanggal', $bulanIni, 'after')
            ->countAllResults();

        // Ambil tanggal cut-off
        $cutoffSetting = $this->settingsModel->where('key', 'tgl_cutoff')->first();
        $tglCutoff = $cutoffSetting ? $cutoffSetting->value : '25';

        // Cek dispensasi aktif untuk user ini bulan ini
        // Dispensasi aktif = status 'disetujui' DAN batas_waktu_buka masih di masa depan
        $dispensasiAktif = $this->dispensasiModel
            ->where('user_id', $userId)
            ->where('bulan_tahun', $bulanIni)
            ->where('status', 'disetujui')
            ->where('batas_waktu_buka >', date('Y-m-d H:i:s'))
            ->first();

        // 10 laporan terbaru milik user bulan ini
        $laporanSaya = $this->laporanModel
            ->where('user_id', $userId)
            ->like('tanggal', $bulanIni, 'after')
            ->orderBy('tanggal', 'DESC')
            ->limit(10)
            ->find();

        $data = [
            'title'            => 'Dashboard PJLP',
            'pageTitle'        => 'Dashboard',
            'totalLaporan'     => $totalLaporan,
            'laporanDisetujui' => $laporanDisetujui,
            'laporanDitolak'   => $laporanDitolak,
            'tglCutoff'        => $tglCutoff,
            'dispensasiAktif'  => $dispensasiAktif,
            'laporanSaya'      => $laporanSaya,
        ];

        return view('dashboard/index_pjlp', $data);
    }
}
