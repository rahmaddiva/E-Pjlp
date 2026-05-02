<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LaporanKinerjaModel;

/**
 * PenggunaController (Admin)
 * Controller untuk Verifikator mengelola data pengguna (CRUD).
 */
class PenggunaController extends BaseController
{
    protected $userModel;
    protected $laporanModel;

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->laporanModel = new LaporanKinerjaModel();
    }

    /**
     * Halaman manajemen pengguna.
     */
    public function index()
    {
        $data = [
            'title'    => 'Manajemen Pengguna',
            'pageTitle' => 'Manajemen Pengguna',
        ];

        return view('admin/pengguna/index', $data);
    }

    /**
     * DataTables Server-Side: Ambil semua data pengguna.
     */
    public function getData()
    {
        $request = $this->request;
        $db = \Config\Database::connect();

        $draw   = (int) $request->getGet('draw');
        $start  = (int) $request->getGet('start');
        $length = (int) $request->getGet('length');
        $search = $request->getGet('search')['value'] ?? '';

        $columns  = ['id', 'nama_lengkap', 'username', 'role', 'created_at'];
        $orderCol = $columns[(int) ($request->getGet('order')[0]['column'] ?? 0)] ?? 'id';
        $orderDir = $request->getGet('order')[0]['dir'] ?? 'ASC';

        // Total Records
        $totalRecords = $db->table('users')->countAllResults();

        // Filtered
        $filterBuilder = $db->table('users');
        if (!empty($search)) {
            $filterBuilder->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('username', $search)
                ->orLike('role', $search)
                ->groupEnd();
        }
        $filteredRecords = $filterBuilder->countAllResults(false);

        // Data
        $dataBuilder = $db->table('users');
        if (!empty($search)) {
            $dataBuilder->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('username', $search)
                ->orLike('role', $search)
                ->groupEnd();
        }
        $data = $dataBuilder->orderBy($orderCol, $orderDir)->limit($length, $start)->get()->getResult();

        $result = [];
        foreach ($data as $i => $row) {
            $roleBadge = $row->role === 'verifikator'
                ? '<span class="badge badge-primary">Verifikator</span>'
                : '<span class="badge badge-info">PJLP</span>';

            // Cek apakah punya laporan (untuk disable tombol hapus)
            $laporanCount = $db->table('laporan_kinerja')->where('user_id', $row->id)->countAllResults();

            $aksi = '<div class="btn-group btn-group-sm">'
                . '<button class="btn btn-warning btn-edit" data-id="' . $row->id . '" data-nama="' . esc($row->nama_lengkap) . '" data-username="' . esc($row->username) . '" data-role="' . $row->role . '" title="Edit"><i class="fas fa-edit"></i></button>';

            if ($laporanCount > 0) {
                $aksi .= '<button class="btn btn-secondary" disabled title="Tidak bisa dihapus (' . $laporanCount . ' laporan)"><i class="fas fa-trash-alt"></i></button>';
            } else {
                $aksi .= '<button class="btn btn-danger btn-hapus" data-id="' . $row->id . '" title="Hapus"><i class="fas fa-trash-alt"></i></button>';
            }
            $aksi .= '</div>';

            $result[] = [
                'no'       => $start + $i + 1,
                'nama'     => esc($row->nama_lengkap),
                'username' => esc($row->username),
                'role'     => $roleBadge,
                'created'  => date('d/m/Y', strtotime($row->created_at)),
                'aksi'     => $aksi,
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
     * Simpan pengguna baru.
     */
    public function simpan()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password'     => 'required|min_length[5]',
            'role'         => 'required|in_list[pjlp,verifikator]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
            ]);
        }

        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'         => $this->request->getPost('role'),
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pengguna berhasil ditambahkan.',
        ]);
    }

    /**
     * Update data pengguna.
     */
    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan.']);
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'role'         => 'required|in_list[pjlp,verifikator]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
            ]);
        }

        $updateData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data pengguna berhasil diperbarui.',
        ]);
    }

    /**
     * Hapus pengguna — hanya jika tidak punya data laporan kinerja.
     */
    public function hapus($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan.']);
        }

        // Jangan hapus diri sendiri
        if ($id == $this->session->get('user_id')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak dapat menghapus akun sendiri.']);
        }

        // Cek apakah user masih punya data laporan kinerja
        $laporanCount = $this->laporanModel->where('user_id', $id)->countAllResults();
        if ($laporanCount > 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pengguna tidak dapat dihapus karena masih memiliki ' . $laporanCount . ' data laporan kinerja.',
            ]);
        }

        $this->userModel->delete($id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pengguna berhasil dihapus.',
        ]);
    }
}
