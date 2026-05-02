<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * AuthController
 * Menangani proses autentikasi: login, logout.
 * Menggunakan password_hash() dan password_verify() untuk keamanan.
 */
class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Menampilkan halaman form login.
     * Jika sudah login, langsung redirect ke dashboard.
     */
    public function loginForm()
    {
        // Jika sudah login, langsung arahkan ke dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Proses autentikasi login.
     * Validasi input, cek username di database, verifikasi password.
     */
    public function login()
    {
        // Validasi input dengan aturan CI4
        $rules = [
            'username' => [
                'rules'  => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required'   => 'Username wajib diisi.',
                    'min_length' => 'Username minimal 3 karakter.',
                    'max_length' => 'Username maksimal 50 karakter.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 5 karakter.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator,
            ]);
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan username (aman dari SQL Injection karena menggunakan Query Builder CI4)
        $user = $this->userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Username tidak ditemukan.');
        }

        // Verifikasi password menggunakan password_verify()
        if (!password_verify($password, $user->password)) {
            return redirect()->to('/login')->with('error', 'Password salah. Silakan coba lagi.');
        }

        // Set session data setelah login berhasil
        $sessionData = [
            'user_id'       => $user->id,
            'username'      => $user->username,
            'nama_lengkap'  => $user->nama_lengkap,
            'role'          => $user->role,
            'foto_profil'   => $user->foto_profil ?? '',
            'isLoggedIn'    => true,
        ];
        $this->session->set($sessionData);

        // Redirect ke dashboard
        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user->nama_lengkap . '!');
    }

    /**
     * Proses logout.
     * Menghapus seluruh session dan redirect ke halaman login.
     */
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
