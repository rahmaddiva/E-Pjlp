<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PermohonanDispensasiModel;

/**
 * DispensasiController (Admin)
 * Controller untuk Verifikator mengelola permohonan dispensasi dari PJLP.
 */
class DispensasiController extends BaseController
{
    protected $dispensasiModel;

    public function __construct()
    {
        $this->dispensasiModel = new PermohonanDispensasiModel();
    }

    /**
     * Halaman kelola dispensasi.
     */
    public function index()
    {
        $data = [
            'title'    => 'Kelola Dispensasi',
            'pageTitle' => 'Kelola Permohonan Dispensasi',
        ];

        return view('admin/dispensasi/index', $data);
    }

    /**
     * DataTables Server-Side: Semua permohonan dispensasi (JOIN users).
     */
    public function getData()
    {
        $request = $this->request;
        $db = \Config\Database::connect();

        $draw   = (int) $request->getGet('draw');
        $start  = (int) $request->getGet('start');
        $length = (int) $request->getGet('length');
        $search = $request->getGet('search')['value'] ?? '';

        $columns  = ['permohonan_dispensasi.id', 'users.nama_lengkap', 'permohonan_dispensasi.bulan_tahun', 'permohonan_dispensasi.alasan', 'permohonan_dispensasi.status', 'permohonan_dispensasi.batas_waktu_buka', 'permohonan_dispensasi.created_at'];
        $orderCol = $columns[(int) ($request->getGet('order')[0]['column'] ?? 6)] ?? 'permohonan_dispensasi.created_at';
        $orderDir = $request->getGet('order')[0]['dir'] ?? 'DESC';

        // --- Total Records ---
        $totalRecords = $db->table('permohonan_dispensasi')->countAllResults();

        // --- Filtered Records ---
        $filterBuilder = $db->table('permohonan_dispensasi')
            ->join('users', 'users.id = permohonan_dispensasi.user_id', 'left');

        if (!empty($search)) {
            $filterBuilder->groupStart()
                ->like('users.nama_lengkap', $search)
                ->orLike('permohonan_dispensasi.alasan', $search)
                ->orLike('permohonan_dispensasi.status', $search)
                ->groupEnd();
        }

        $filteredRecords = $filterBuilder->countAllResults(false);

        // --- Data dengan pagination ---
        $dataBuilder = $db->table('permohonan_dispensasi')
            ->select('permohonan_dispensasi.*, users.nama_lengkap')
            ->join('users', 'users.id = permohonan_dispensasi.user_id', 'left');

        if (!empty($search)) {
            $dataBuilder->groupStart()
                ->like('users.nama_lengkap', $search)
                ->orLike('permohonan_dispensasi.alasan', $search)
                ->orLike('permohonan_dispensasi.status', $search)
                ->groupEnd();
        }

        $data = $dataBuilder->orderBy($orderCol, $orderDir)
            ->limit($length, $start)
            ->get()->getResult();

        $result = [];
        foreach ($data as $i => $row) {
            $badgeClass = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger'];
            $status = $row->status ?? 'menunggu';

            $batasWaktu = '-';
            if ($status === 'disetujui' && !empty($row->batas_waktu_buka)) {
                $batasWaktu = date('d/m/Y H:i', strtotime($row->batas_waktu_buka));
                if (strtotime($row->batas_waktu_buka) < time()) {
                    $batasWaktu .= ' <span class="badge badge-dark">Expired</span>';
                } else {
                    $batasWaktu .= ' <span class="badge badge-info">Aktif</span>';
                }
            }

            // Tombol aksi hanya untuk status menunggu
            $aksi = '';
            if ($status === 'menunggu') {
                $aksi = '<div class="btn-group btn-group-sm">'
                    . '<button class="btn btn-success btn-proses" data-id="' . $row->id . '" data-aksi="disetujui" title="Setujui"><i class="fas fa-check"></i></button>'
                    . '<button class="btn btn-danger btn-proses" data-id="' . $row->id . '" data-aksi="ditolak" title="Tolak"><i class="fas fa-times"></i></button>'
                    . '</div>';
            } else {
                $aksi = '<span class="text-muted text-sm">—</span>';
            }

            $result[] = [
                'no'          => $start + $i + 1,
                'nama'        => esc($row->nama_lengkap ?? '-'),
                'bulan_tahun' => date('F Y', strtotime($row->bulan_tahun . '-01')),
                'alasan'      => esc($row->alasan),
                'status'      => '<span class="badge badge-' . ($badgeClass[$status] ?? 'secondary') . '">' . ucfirst($status) . '</span>',
                'batas_waktu' => $batasWaktu,
                'created_at'  => date('d/m/Y H:i', strtotime($row->created_at)),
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
     * Proses permohonan dispensasi (setujui dengan batas waktu / tolak).
     */
    public function proses()
    {
        $id   = $this->request->getPost('id');
        $aksi = $this->request->getPost('aksi');
        $jam  = (int) $this->request->getPost('jam_dispensasi'); // Durasi dalam jam

        if (!in_array($aksi, ['disetujui', 'ditolak'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Aksi tidak valid.']);
        }

        $dispensasi = $this->dispensasiModel->find($id);
        if (!$dispensasi) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permohonan tidak ditemukan.']);
        }

        $updateData = ['status' => $aksi];

        // Jika disetujui, hitung batas waktu buka berdasarkan durasi jam
        if ($aksi === 'disetujui') {
            if ($jam < 1) $jam = 24; // Default 24 jam
            $updateData['batas_waktu_buka'] = date('Y-m-d H:i:s', strtotime('+' . $jam . ' hours'));
        }

        $this->dispensasiModel->update($id, $updateData);

        $label = $aksi === 'disetujui' ? 'disetujui (' . $jam . ' jam)' : 'ditolak';
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Permohonan dispensasi berhasil ' . $label . '.',
        ]);
    }
}
