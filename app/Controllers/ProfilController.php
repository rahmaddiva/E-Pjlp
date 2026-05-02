<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * ProfilController
 * Controller untuk semua user mengelola profil sendiri.
 * - Ubah nama, username
 * - Upload/ganti foto profil
 * - Ganti password
 */
class ProfilController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Halaman profil user.
     */
    public function index()
    {
        $userId = $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        $data = [
            'title'     => 'Profil Saya',
            'pageTitle' => 'Profil Saya',
            'user'      => $user,
        ];

        return view('profil/index', $data);
    }

    /**
     * Update data profil (nama, username).
     */
    public function update()
    {
        $userId = $this->session->get('user_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,' . $userId . ']',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
            ]);
        }

        $this->userModel->update($userId, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
        ]);

        // Update session data
        $this->session->set('nama_lengkap', $this->request->getPost('nama_lengkap'));

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Profil berhasil diperbarui.',
        ]);
    }

    /**
     * Upload foto profil.
     */
    public function uploadFoto()
    {
        $userId = $this->session->get('user_id');
        $foto   = $this->request->getFile('foto_profil');

        if (!$foto || !$foto->isValid()) {
            $errorCode = $foto ? $foto->getError() : 'no file';
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'File foto tidak valid. (Error: ' . $errorCode . ')',
            ]);
        }

        // Validasi file
        $rules = [
            'foto_profil' => 'uploaded[foto_profil]|max_size[foto_profil,5120]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => implode('<br>', $this->validator->getErrors()),
            ]);
        }

        // Pastikan direktori upload ada
        $uploadPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profil';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Hapus foto lama jika ada
        $user = $this->userModel->find($userId);
        if (!empty($user->foto_profil)) {
            $oldFile = $uploadPath . DIRECTORY_SEPARATOR . $user->foto_profil;
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        // Generate nama file unik dan pindahkan
        $newName = 'profil_' . $userId . '_' . $foto->getRandomName();

        try {
            $foto->move($uploadPath, $newName);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan file: ' . $e->getMessage(),
            ]);
        }

        $this->userModel->update($userId, [
            'foto_profil' => $newName,
        ]);


        // Update session
        $this->session->set('foto_profil', $newName);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Foto profil berhasil diperbarui.',
            'foto_url' => base_url('uploads/profil/' . $newName),
        ]);
    }

    /**
     * Ganti password.
     */
    public function gantiPassword()
    {
        $userId = $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi   = $this->request->getPost('konfirmasi_password');

        // Verifikasi password lama
        if (!password_verify($passwordLama, $user->password)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Password lama tidak sesuai.',
            ]);
        }

        if (strlen($passwordBaru) < 5) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Password baru minimal 5 karakter.',
            ]);
        }

        if ($passwordBaru !== $konfirmasi) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Konfirmasi password tidak cocok.',
            ]);
        }

        $this->userModel->update($userId, [
            'password' => password_hash($passwordBaru, PASSWORD_BCRYPT),
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Password berhasil diubah.',
        ]);
    }
}
