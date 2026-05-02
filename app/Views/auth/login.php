<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Login - e-Kinerja PJLP Dinas P3AP2KB Kab. Tanah Laut">
    <title>Login | e-Kinerja PJLP</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">

    <style>
        /* Custom styling untuk halaman login */
        .login-page {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #1e3c72 100%);
            min-height: 100vh;
        }
        .login-box {
            width: 420px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: none;
        }
        .card-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border-radius: 12px 12px 0 0 !important;
            padding: 30px 20px;
        }
        .login-logo-text {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }
        .login-logo-sub {
            color: rgba(255,255,255,0.85);
            font-size: 0.85rem;
            margin-top: 5px;
        }
        .card-body {
            padding: 30px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.4);
        }
        .input-group .form-control {
            border-radius: 8px 0 0 8px !important;
            border-right: none;
            padding: 10px 15px;
        }
        .input-group-text {
            border-radius: 0 8px 8px 0 !important;
            border-left: none;
            background-color: #f8f9fa;
        }
        .login-card-body .input-group .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.15);
        }
        .gov-badge {
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 5px 15px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .gov-badge small {
            color: rgba(255,255,255,0.9);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
    <!-- Card Login -->
    <div class="card">
        <!-- Header Branding -->
        <div class="card-header text-center">
            <div class="gov-badge">
                <small>Pemerintah Kabupaten Tanah Laut</small>
            </div>
            <div class="login-logo-text">
                <i class="fas fa-clipboard-check mr-2"></i>e-Kinerja PJLP
            </div>
            <div class="login-logo-sub">
                Dinas P3AP2KB &mdash; Sistem Kinerja Pegawai
            </div>
        </div>

        <!-- Form Login -->
        <div class="card-body login-card-body">
            <p class="login-box-msg text-muted">Masuk ke akun Anda untuk melanjutkan</p>

            <!-- Pesan Error -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    <small><?= session()->getFlashdata('error') ?></small>
                    <button type="button" class="close py-2" data-dismiss="alert"><span>&times;</span></button>
                </div>
            <?php endif; ?>

            <!-- Pesan Validasi -->
            <?php if (isset($validation)): ?>
                <div class="alert alert-warning alert-dismissible fade show py-2" role="alert">
                    <small><?= $validation->listErrors() ?></small>
                    <button type="button" class="close py-2" data-dismiss="alert"><span>&times;</span></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login') ?>" method="post" id="form-login">
                <?= csrf_field() ?>

                <div class="input-group mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" 
                           value="<?= old('username') ?>" required autofocus id="input-username">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" 
                           required id="input-password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember">
                            <label for="remember" class="text-muted">
                                <small>Ingat saya</small>
                            </label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block" id="btn-login">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.card-body -->

        <!-- Footer Card -->
        <div class="card-footer text-center py-3" style="background:#f8f9fa; border-radius: 0 0 12px 12px;">
            <small class="text-muted">
                &copy; <?= date('Y') ?> Dinas P3AP2KB &mdash; Kab. Tanah Laut
            </small>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>
</body>
</html>
