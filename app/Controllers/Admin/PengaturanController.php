<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SysSettingsModel;

/**
 * PengaturanController (Admin)
 * Controller untuk Verifikator mengelola pengaturan sistem (cut-off, dll).
 */
class PengaturanController extends BaseController
{
    protected $settingsModel;

    public function __construct()
    {
        $this->settingsModel = new SysSettingsModel();
    }

    /**
     * Halaman pengaturan sistem.
     */
    public function index()
    {
        // Ambil semua settings
        $settings = $this->settingsModel->findAll();
        $settingsMap = [];
        foreach ($settings as $s) {
            $settingsMap[$s->key] = $s->value;
        }

        $data = [
            'title'        => 'Pengaturan Sistem',
            'pageTitle'     => 'Pengaturan Sistem',
            'settings'     => $settingsMap,
        ];

        return view('admin/pengaturan/index', $data);
    }

    /**
     * Simpan perubahan pengaturan.
     */
    public function simpan()
    {
        $tglCutoff    = $this->request->getPost('tgl_cutoff');
        $namaInstansi = $this->request->getPost('nama_instansi');
        $namaAplikasi = $this->request->getPost('nama_aplikasi');

        // Validasi tanggal cut-off (1-31)
        if ($tglCutoff < 1 || $tglCutoff > 31) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tanggal cut-off harus antara 1 - 31.',
            ]);
        }

        // Update atau insert masing-masing setting
        $this->updateSetting('tgl_cutoff', $tglCutoff);
        if ($namaInstansi) $this->updateSetting('nama_instansi', $namaInstansi);
        if ($namaAplikasi) $this->updateSetting('nama_aplikasi', $namaAplikasi);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pengaturan berhasil disimpan.',
        ]);
    }

    /**
     * Helper: Update atau insert setting berdasarkan key.
     */
    private function updateSetting(string $key, string $value)
    {
        $existing = $this->settingsModel->where('key', $key)->first();
        if ($existing) {
            $this->settingsModel->update($existing->id, ['value' => $value]);
        } else {
            $this->settingsModel->save(['key' => $key, 'value' => $value]);
        }
    }
}
