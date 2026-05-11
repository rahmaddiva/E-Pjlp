<?php
/**
 * Sidebar Menu - Disesuaikan berdasarkan role user.
 */
$role = session()->get('role') ?? '';
$currentUrl = current_url();
// Ambil foto dari session, fallback ke database jika kosong
$fotoProfil = session()->get('foto_profil');
if (empty($fotoProfil) && session()->get('user_id')) {
    $dbUser = db_connect()->table('users')->select('foto_profil')->where('id', session()->get('user_id'))->get()->getRow();
    $fotoProfil = $dbUser->foto_profil ?? '';
    if (!empty($fotoProfil)) {
        session()->set('foto_profil', $fotoProfil);
    }
}
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('/dashboard') ?>" class="brand-link">
        <img src="<?= base_url('assets/dist/img/AdminLTELogo.png') ?>" alt="e-Kinerja PJLP" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>e-Kinerja</b> PJLP</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= !empty($fotoProfil) ? base_url('uploads/profil/' . $fotoProfil) : base_url('assets/dist/img/user2-160x160.jpg') ?>" class="elevation-2" alt="User Image" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover;">
            </div>
            <div class="info">
                <a href="<?= base_url('/profil') ?>" class="d-block"><?= esc(session()->get('nama_lengkap') ?? 'User') ?></a>
                <small class="text-muted">
                    <i class="fas fa-circle text-<?= $role === 'verifikator' ? 'success' : 'info' ?> mr-1" style="font-size:8px;"></i>
                    <?= ucfirst($role) ?>
                </small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

                <!-- ============================== -->
                <!-- MENU: DASHBOARD (Semua Role)   -->
                <!-- ============================== -->
                <li class="nav-header">MENU UTAMA</li>
                <li class="nav-item">
                    <a href="<?= base_url('/dashboard') ?>" class="nav-link <?= strpos($currentUrl, '/dashboard') !== false || $currentUrl === base_url('/') ? 'active' : '' ?>" id="menu-dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if ($role === 'pjlp'): ?>
                <!-- ============================== -->
                <!-- MENU KHUSUS: PJLP (Pegawai)   -->
                <!-- ============================== -->
                <li class="nav-header">LAPORAN</li>
                <li class="nav-item">
                    <a href="<?= base_url('/laporan-kinerja') ?>" class="nav-link <?= strpos($currentUrl, 'laporan-kinerja') !== false ? 'active' : '' ?>" id="menu-laporan-kinerja">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Laporan Kinerja</p>
                    </a>
                </li>

                <li class="nav-header">PERMOHONAN</li>
                <li class="nav-item">
                    <a href="<?= base_url('/dispensasi') ?>" class="nav-link <?= strpos($currentUrl, 'dispensasi') !== false ? 'active' : '' ?>" id="menu-dispensasi">
                        <i class="nav-icon fas fa-unlock-alt"></i>
                        <p>Ajukan Dispensasi</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($role === 'verifikator'): ?>
                <!-- ================================= -->
                <!-- MENU KHUSUS: VERIFIKATOR (Admin)  -->
                <!-- ================================= -->
                <li class="nav-header">VERIFIKASI</li>
                <li class="nav-item">
                    <a href="<?= base_url('/admin/verifikasi-laporan') ?>" class="nav-link <?= strpos($currentUrl, 'verifikasi-laporan') !== false ? 'active' : '' ?>" id="menu-verifikasi-laporan">
                        <i class="nav-icon fas fa-check-double"></i>
                        <p>Verifikasi Laporan</p>
                    </a>
                </li>

                <li class="nav-header">KELOLA DATA</li>
                <li class="nav-item">
                    <a href="<?= base_url('/admin/pengguna') ?>" class="nav-link <?= strpos($currentUrl, 'pengguna') !== false ? 'active' : '' ?>" id="menu-manajemen-pengguna">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Manajemen Pengguna</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/admin/dispensasi') ?>" class="nav-link <?= strpos($currentUrl, 'admin/dispensasi') !== false ? 'active' : '' ?>" id="menu-kelola-dispensasi">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Kelola Dispensasi</p>
                    </a>
                </li>

                <li class="nav-header">PENGATURAN</li>
                <li class="nav-item">
                    <a href="<?= base_url('/admin/pengaturan') ?>" class="nav-link <?= strpos($currentUrl, 'pengaturan') !== false ? 'active' : '' ?>" id="menu-pengaturan-cutoff">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Pengaturan Cut-Off</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- ============================== -->
                <!-- AKUN                           -->
                <!-- ============================== -->
                <li class="nav-header">AKUN</li>
                <li class="nav-item">
                    <a href="<?= base_url('/profil') ?>" class="nav-link <?= strpos($currentUrl, '/profil') !== false ? 'active' : '' ?>" id="menu-profil">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>Profil Saya</p>
                    </a>
                </li>
                <li class="nav-item">
                    <form action="<?= base_url('/logout') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <button type="submit" class="nav-link btn btn-link text-left w-100" id="menu-logout">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                            <p class="text-danger">Logout</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
