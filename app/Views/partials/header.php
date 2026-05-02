<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <!-- Tombol Toggle Sidebar -->
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/dashboard') ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifikasi (placeholder untuk pengembangan) -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="notif-dropdown">
                <i class="far fa-bell"></i>
                <?php if (isset($notifCount) && $notifCount > 0): ?>
                    <span class="badge badge-warning navbar-badge"><?= $notifCount ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">Notifikasi</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item text-center text-muted">
                    <i class="fas fa-info-circle mr-1"></i> Belum ada notifikasi baru
                </a>
            </div>
        </li>

        <!-- Fullscreen Toggle -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" id="user-dropdown">
                <i class="fas fa-user-circle mr-1"></i>
                <span class="d-none d-md-inline"><?= session()->get('nama_lengkap') ?? 'User' ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-item disabled">
                    <i class="fas fa-id-badge mr-2"></i>
                    <small class="text-muted text-uppercase"><?= session()->get('role') ?? '-' ?></small>
                </div>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url('/logout') ?>" class="dropdown-item text-danger" id="btn-logout">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
