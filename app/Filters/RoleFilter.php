<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter Role / Hak Akses
 * Memastikan user memiliki role yang sesuai untuk mengakses halaman tertentu.
 * Argumen role dikirim dari konfigurasi route, misal: ['filter' => 'role:verifikator']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');

        // Jika belum login, arahkan ke login
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = $session->get('role');

        // Cek apakah role user termasuk dalam daftar role yang diizinkan
        if (!empty($arguments) && !in_array($userRole, $arguments)) {
            // User tidak memiliki akses, tampilkan 403
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah response
    }
}
