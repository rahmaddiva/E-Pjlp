<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="e-Kinerja PJLP - Sistem Pencatatan dan Verifikasi Kinerja PJLP Dinas P3AP2KB Kab. Tanah Laut">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    <script>
        (function() {
            if (localStorage.getItem('dashboardTheme') === 'dark') {
                document.documentElement.classList.add('theme-dark-preload');
            }
        })();
    </script>
    <title><?= $title ?? 'Dashboard' ?> | e-Kinerja PJLP</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
    <!-- Toastr -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/toastr/toastr.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">

    <style>
        :root {
            --app-bg: #f4f6f9;
            --app-surface: #ffffff;
            --app-surface-alt: #f8f9fa;
            --app-border: #dee2e6;
            --app-text: #212529;
            --app-muted: #6c757d;
            --app-link: #007bff;
            --app-input-bg: #ffffff;
            --app-input-border: #ced4da;
            --app-table-hover: rgba(0, 0, 0, .035);
        }

        body.theme-dark {
            --app-bg: #111827;
            --app-surface: #1f2937;
            --app-surface-alt: #273244;
            --app-border: #374151;
            --app-text: #f3f4f6;
            --app-muted: #cbd5e1;
            --app-link: #93c5fd;
            --app-input-bg: #111827;
            --app-input-border: #4b5563;
            --app-table-hover: rgba(255, 255, 255, .06);
            background: var(--app-bg);
            color: var(--app-text);
        }

        html.theme-dark-preload,
        html.theme-dark-preload body {
            background: #111827;
        }

        body.theme-dark .content-wrapper,
        body.theme-dark .main-footer,
        body.theme-dark .control-sidebar {
            background: var(--app-bg);
            color: var(--app-text);
        }

        body.theme-dark .main-header.navbar {
            background: var(--app-surface);
            border-color: var(--app-border);
        }

        body.theme-dark .navbar-light .navbar-nav .nav-link,
        body.theme-dark .navbar-light .navbar-nav .nav-link:focus,
        body.theme-dark .navbar-light .navbar-nav .nav-link:hover,
        body.theme-dark .breadcrumb-item.active,
        body.theme-dark .content-header h1,
        body.theme-dark .card-title,
        body.theme-dark .info-box-text,
        body.theme-dark .info-box-number,
        body.theme-dark label,
        body.theme-dark h1,
        body.theme-dark h2,
        body.theme-dark h3,
        body.theme-dark h4,
        body.theme-dark h5,
        body.theme-dark h6,
        body.theme-dark p,
        body.theme-dark td,
        body.theme-dark th {
            color: var(--app-text) !important;
        }

        body.theme-dark .text-muted,
        body.theme-dark small.text-muted,
        body.theme-dark .dropdown-item.disabled,
        body.theme-dark .card-subtitle {
            color: var(--app-muted) !important;
        }

        body.theme-dark a,
        body.theme-dark .text-primary {
            color: var(--app-link) !important;
        }

        body.theme-dark .card,
        body.theme-dark .info-box,
        body.theme-dark .modal-content,
        body.theme-dark .dropdown-menu,
        body.theme-dark .list-group-item,
        body.theme-dark .callout,
        body.theme-dark .filter-card {
            background: var(--app-surface) !important;
            border-color: var(--app-border) !important;
            color: var(--app-text) !important;
        }

        body.theme-dark .card-header,
        body.theme-dark .card-footer,
        body.theme-dark .modal-header,
        body.theme-dark .modal-footer,
        body.theme-dark .dropdown-header,
        body.theme-dark .bg-light,
        body.theme-dark .thead-light th {
            background: var(--app-surface-alt) !important;
            border-color: var(--app-border) !important;
            color: var(--app-text) !important;
        }

        body.theme-dark .table,
        body.theme-dark .table td,
        body.theme-dark .table th {
            background: transparent;
            border-color: var(--app-border);
            color: var(--app-text) !important;
        }

        body.theme-dark .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, .035);
        }

        body.theme-dark .table-hover tbody tr:hover {
            background-color: var(--app-table-hover);
            color: var(--app-text);
        }

        body.theme-dark .form-control,
        body.theme-dark .custom-select,
        body.theme-dark .custom-file-label,
        body.theme-dark .select2-selection,
        body.theme-dark input,
        body.theme-dark textarea,
        body.theme-dark select {
            background: var(--app-input-bg) !important;
            border-color: var(--app-input-border) !important;
            color: var(--app-text) !important;
        }

        body.theme-dark .form-control::placeholder,
        body.theme-dark textarea::placeholder,
        body.theme-dark input::placeholder {
            color: #9ca3af !important;
        }

        body.theme-dark .dropdown-item {
            color: var(--app-text);
        }

        body.theme-dark .dropdown-item:hover,
        body.theme-dark .dropdown-item:focus {
            background: var(--app-surface-alt);
            color: var(--app-text);
        }

        body.theme-dark .border,
        body.theme-dark .border-left,
        body.theme-dark .border-right,
        body.theme-dark .border-top,
        body.theme-dark .border-bottom,
        body.theme-dark hr,
        body.theme-dark .dropdown-divider {
            border-color: var(--app-border) !important;
        }

        body.theme-dark .page-link {
            background: var(--app-surface);
            border-color: var(--app-border);
            color: var(--app-link);
        }

        body.theme-dark .page-item.disabled .page-link {
            background: var(--app-surface-alt);
            border-color: var(--app-border);
            color: var(--app-muted);
        }

        body.theme-dark .alert-success {
            background: #123524;
            border-color: #1f6b45;
            color: #d1fae5;
        }

        body.theme-dark .alert-danger {
            background: #3f1518;
            border-color: #842029;
            color: #fee2e2;
        }

        body.theme-dark .alert-warning,
        body.theme-dark .alert-info {
            background: #3a2f12;
            border-color: #8a6d1d;
            color: #fde68a;
        }

        body.theme-dark .btn-outline-primary {
            color: #93c5fd;
            border-color: #3b82f6;
        }

        body.theme-dark .btn-outline-primary:hover {
            background: #2563eb;
            color: #ffffff !important;
        }

        body.theme-dark .btn-outline-warning {
            color: #facc15;
            border-color: #eab308;
        }

        body.theme-dark .btn-outline-info {
            color: #67e8f9;
            border-color: #06b6d4;
        }

        body.theme-dark .badge-warning,
        body.theme-dark .bg-warning {
            color: #1f2937 !important;
        }

        body.theme-dark .dataTables_wrapper .dataTables_info,
        body.theme-dark .dataTables_wrapper .dataTables_length label,
        body.theme-dark .dataTables_wrapper .dataTables_filter label {
            color: var(--app-muted) !important;
        }

        body.theme-dark .laporan-item {
            background: var(--app-surface-alt) !important;
            color: var(--app-text) !important;
        }

        body.theme-dark .laporan-item:hover {
            background: #303b4f !important;
        }

        .theme-toggle {
            border: 0;
            cursor: pointer;
        }

        .theme-toggle:focus {
            box-shadow: none;
        }

        #menu-logout {
            border: 0;
            background: transparent;
        }
    </style>

    <!-- Logo -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/dist/img/AdminLTELogo.png') ?>">

    <!-- Custom CSS Tambahan per halaman -->
    <?= $this->renderSection('css') ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">

        <!-- === HEADER / NAVBAR === -->
        <?= $this->include('partials/header') ?>

        <!-- === SIDEBAR === -->
        <?= $this->include('partials/sidebar') ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><?= $pageTitle ?? 'Dashboard' ?></h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Home</a></li>
                                <?php if (isset($breadcrumb)): ?>
                                    <?php foreach ($breadcrumb as $item): ?>
                                        <li class="breadcrumb-item <?= isset($item['active']) ? 'active' : '' ?>">
                                            <?php if (isset($item['url'])): ?>
                                                <a href="<?= $item['url'] ?>"><?= $item['label'] ?></a>
                                            <?php else: ?>
                                                <?= $item['label'] ?>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="breadcrumb-item active"><?= $pageTitle ?? 'Dashboard' ?></li>
                                <?php endif; ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <!-- Flash Messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i><?= session()->getFlashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    <?php endif; ?>

                    <!-- === KONTEN UTAMA HALAMAN === -->
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- === FOOTER === -->
        <?= $this->include('partials/footer') ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
        </aside>

    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <!-- overlayScrollbars -->
    <script src="<?= base_url('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') ?>"></script>
    <!-- SweetAlert2 -->
    <script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
    <!-- Toastr -->
    <script src="<?= base_url('assets/plugins/toastr/toastr.min.js') ?>"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>

    <!-- CSRF Token Setup untuk AJAX -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="<?= csrf_token() ?>"]').attr('content')
            }
        });
        // Kirim CSRF token di setiap AJAX POST via data
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';

        (function() {
            var $body = $('body');
            var $toggle = $('#theme-toggle');
            var $icon = $('#theme-toggle-icon');
            var $text = $('#theme-toggle-text');

            function applyTheme(theme) {
                var isDark = theme === 'dark';
                $body.toggleClass('theme-dark', isDark);
                $icon.toggleClass('fa-moon', !isDark).toggleClass('fa-sun', isDark);
                $text.text(isDark ? 'Light' : 'Dark');
                localStorage.setItem('dashboardTheme', theme);
            }

            applyTheme(localStorage.getItem('dashboardTheme') || 'light');

            $toggle.on('click', function() {
                applyTheme($body.hasClass('theme-dark') ? 'light' : 'dark');
            });
        })();
    </script>

    <!-- Custom JS Tambahan per halaman -->
    <?= $this->renderSection('js') ?>
</body>

</html>
