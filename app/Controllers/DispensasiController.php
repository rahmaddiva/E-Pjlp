<?php

namespace App\Controllers;

use App\Models\PermohonanDispensasiModel;
use App\Models\SysSettingsModel;

/**
 * DispensasiController
 * Controller untuk PJLP mengajukan permohonan dispensasi (buka kunci form input).
 */
class DispensasiController extends BaseController
{
    protected $dispensasiModel;
    protected $settingsModel;

    public function __construct()
    {
        $this->dispensasiModel = new PermohonanDispensasiModel();
        $this->settingsModel  = new SysSettingsModel();
    }

    /**
     * Halaman utama Dispensasi PJLP.
     */
    public function index()
    {
        $cutoffSetting = $this->settingsModel->where('key', 'tgl_cutoff')->first();
        $tglCutoff = $cutoffSetting ? (int) $cutoffSetting->value : 25;
        $today = (int) date('d');

        $data = [
            'title'          => 'Permohonan Dispensasi',
            'pageTitle'      => 'Permohonan Dispensasi',
            'isCutoffLocked' => $today > $tglCutoff,
            'tglCutoff'      => $tglCutoff,
        ];

        return view('dispensasi/index', $data);
    }

    /**
     * DataTables Server-Side: Ambil data permohonan dispensasi milik user.
     */
    public function getData()
    {
        $request = $this->request;
        $userId  = $this->session->get('user_id');

        $draw   = (int) $request->getGet('draw');
        $start  = (int) $request->getGet('start');
        $length = (int) $request->getGet('length');
        $search = $request->getGet('search')['value'] ?? '';

        $columns  = ['id', 'bulan_tahun', 'alasan', 'status', 'batas_waktu_buka', 'created_at'];
        $orderCol = $columns[(int) ($request->getGet('order')[0]['column'] ?? 5)] ?? 'created_at';
        $orderDir = $request->getGet('order')[0]['dir'] ?? 'DESC';

        $builder = $this->dispensasiModel->where('user_id', $userId);
        $totalRecords = $this->dispensasiModel->where('user_id', $userId)->countAllResults(false);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('bulan_tahun', $search)
                ->orLike('alasan', $search)
                ->orLike('status', $search)
                ->groupEnd();
        }

        $filteredRecords = $builder->countAllResults(false);
        $data = $builder->orderBy($orderCol, $orderDir)->limit($length, $start)->find();

        $result = [];
        foreach ($data as $i => $row) {
            $badgeClass = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger'];
            $status = $row->status ?? 'menunggu';

            // Format batas waktu
            $batasWaktu = '-';
            if ($status === 'disetujui' && !empty($row->batas_waktu_buka)) {
                $batasWaktu = date('d/m/Y H:i', strtotime($row->batas_waktu_buka));
                // Cek apakah sudah expired
                if (strtotime($row->batas_waktu_buka) < time()) {
                    $batasWaktu .= ' <span class="badge badge-dark">Expired</span>';
                } else {
                    $batasWaktu .= ' <span class="badge badge-info">Aktif</span>';
                }
            }

            $result[] = [
                'no'           => $start + $i + 1,
                'bulan_tahun'  => date('F Y', strtotime($row->bulan_tahun . '-01')),
                'alasan'       => esc($row->alasan),
                'status'       => '<span class="badge badge-' . ($badgeClass[$status] ?? 'secondary') . '">' . ucfirst($status) . '</span>',
                'batas_waktu'  => $batasWaktu,
                'created_at'   => date('d/m/Y H:i', strtotime($row->created_at)),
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
     * Ajukan permohonan dispensasi baru.
     */
    public function ajukan()
    {
        $rules = [
            'alasan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
            ]);
        }

        $userId   = $this->session->get('user_id');
        $bulanIni = date('Y-m');

        // Cek apakah sudah ada permohonan yang masih menunggu untuk bulan ini
        $existing = $this->dispensasiModel
            ->where('user_id', $userId)
            ->where('bulan_tahun', $bulanIni)
            ->where('status', 'menunggu')
            ->first();

        if ($existing) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Anda sudah memiliki permohonan dispensasi yang masih menunggu untuk bulan ini.',
            ]);
        }

        $this->dispensasiModel->save([
            'user_id'     => $userId,
            'bulan_tahun' => $bulanIni,
            'alasan'      => $this->request->getPost('alasan'),
            'status'      => 'menunggu',
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Permohonan dispensasi berhasil diajukan. Menunggu persetujuan admin.',
        ]);
    }
}
