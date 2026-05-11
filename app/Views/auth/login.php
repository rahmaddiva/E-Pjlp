<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        body.login-page {
            min-height: 100vh;
            background: #e9eef3;
            color: #243447;
        }

        .login-shell {
            width: min(1040px, calc(100vw - 32px));
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(31, 45, 61, .12);
            background: #ffffff;
        }

        .login-hero {
            position: relative;
            padding: 46px;
            color: #fff;
            background: #134b70;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 74px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #ffffff;
            color: #134b70;
        }

        .brand-text strong {
            display: block;
            font-size: 1.15rem;
            line-height: 1.1;
            letter-spacing: .03em;
        }

        .brand-text span {
            font-size: .78rem;
            opacity: .78;
        }

        .hero-title {
            max-width: 460px;
            font-weight: 800;
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.05;
            letter-spacing: -.03em;
            margin-bottom: 20px;
        }

        .hero-copy {
            max-width: 430px;
            font-size: 1rem;
            line-height: 1.75;
            color: rgba(255, 255, 255, .82);
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: 430px;
            margin-top: 46px;
        }

        .stat-card {
            padding: 16px;
            border-radius: 8px;
            background: #0f3d5c;
            border: 1px solid #2d6388;
        }

        .stat-card strong {
            display: block;
            font-size: 1.25rem;
        }

        .stat-card span {
            font-size: .74rem;
            color: rgba(255, 255, 255, .74);
        }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px;
            background: #ffffff;
        }

        .login-card-modern {
            width: 100%;
            max-width: 380px;
        }

        .login-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eef3f7;
            color: #134b70;
            font-weight: 700;
            font-size: .78rem;
            margin-bottom: 18px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.035em;
            margin-bottom: 8px;
            color: #172033;
        }

        .login-subtitle {
            color: #6c7888;
            margin-bottom: 28px;
        }

        .form-control.login-input {
            height: 52px;
            border-radius: 8px;
            border: 1px solid #cfd9e3;
            background: #ffffff;
            padding-left: 48px;
            font-weight: 600;
        }

        .form-control.login-input:focus {
            border-color: #134b70;
            box-shadow: 0 0 0 .2rem rgba(19, 75, 112, .12);
            background: #fff;
        }

        .field-wrap {
            position: relative;
            margin-bottom: 16px;
        }

        .field-icon {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: #7d8ea3;
            z-index: 2;
        }

        .btn-login-modern {
            height: 52px;
            border-radius: 8px;
            border: 0;
            background: #134b70;
            box-shadow: none;
            font-weight: 800;
            letter-spacing: .01em;
        }

        .btn-login-modern:hover {
            background: #0f3d5c;
            box-shadow: none;
        }

        .login-note {
            margin-top: 22px;
            padding: 14px 16px;
            border-radius: 8px;
            background: #f4f6f8;
            color: #657385;
            font-size: .86rem;
        }

        .alert {
            border-radius: 8px;
        }

        @media (max-width: 840px) {
            body.login-page {
                padding: 16px 0;
            }

            .login-shell {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .login-hero {
                padding: 32px;
            }

            .brand-mark {
                margin-bottom: 44px;
            }

            .hero-stats {
                grid-template-columns: 1fr;
                margin-top: 28px;
            }

            .login-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body class="hold-transition login-page">
    <main class="login-shell">
        <section class="login-hero">
            <div class="brand-mark">
                <div class="brand-icon">
                    <i class="fas fa-clipboard-check fa-lg"></i>
                </div>
                <div class="brand-text">
                    <strong>e-Kinerja PJLP</strong>
                    <span>Sistem pelaporan kinerja digital</span>
                </div>
            </div>
            <h1 class="hero-title">Pantau kinerja harian dengan lebih rapi.</h1>
            <p class="hero-copy">
                Catat laporan, unggah bukti kegiatan, ajukan dispensasi, dan lakukan verifikasi dalam satu sistem yang terpusat.
            </p>
            <div class="hero-stats">
                <div class="stat-card">
                    <strong>Real-time</strong>
                    <span>Status laporan</span>
                </div>
                <div class="stat-card">
                    <strong>PDF</strong>
                    <span>Cetak rekap</span>
                </div>
                <div class="stat-card">
                    <strong>Aman</strong>
                    <span>Akses berbasis role</span>
                </div>
            </div>
        </section>

        <section class="login-panel">
            <div class="login-card-modern">
                <div class="login-eyebrow">
                    <i class="fas fa-shield-alt"></i>
                    Area pengguna terdaftar
                </div>
                <h2 class="login-title">Masuk akun</h2>
                <p class="login-subtitle">Gunakan username dan password yang telah diberikan admin.</p>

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

                <form action="<?= base_url('/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="field-wrap">
                        <i class="fas fa-user field-icon"></i>
                        <input type="text" name="username" class="form-control login-input" placeholder="Username" value="<?= old('username') ?>" required autofocus autocomplete="username">
                    </div>
                    <div class="field-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" name="password" class="form-control login-input" placeholder="Password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-login-modern">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk Sekarang
                    </button>
                </form>

                <div class="login-note">
                    <i class="fas fa-info-circle mr-1"></i>
                    Jika tidak dapat masuk, hubungi verifikator/admin untuk reset akun.
                </div>
            </div>
        </section>
    </main>

    <!-- jQuery -->
    <script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>
</body>

</html>
