<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<style>
    .profil-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #007bff;
        box-shadow: 0 4px 15px rgba(0, 123, 255, .2);
        cursor: pointer;
        transition: transform 0.2s;
    }

    .profil-avatar:hover {
        transform: scale(1.05);
    }

    .avatar-overlay {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #007bff;
        color: #fff;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
    }

    .profil-card {
        border-radius: 12px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Foto Profil & Info -->
    <div class="col-lg-4">
        <div class="card shadow-sm profil-card">
            <div class="card-body text-center py-4">
                <div class="position-relative d-inline-block mb-3">
                    <img src="<?= !empty($user->foto_profil) ? base_url('uploads/profil/' . $user->foto_profil) : base_url('assets/dist/img/user2-160x160.jpg') ?>"
                        class="profil-avatar" alt="Foto Profil" id="preview-foto">
                    <label for="input-foto" class="avatar-overlay mb-0" title="Ganti Foto">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                <h5 class="font-weight-bold mb-1"><?= esc($user->nama_lengkap) ?></h5>
                <p class="text-muted mb-2">@<?= esc($user->username) ?></p>
                <span class="badge badge-<?= $user->role === 'verifikator' ? 'primary' : 'info' ?> px-3 py-2">
                    <?= ucfirst($user->role) ?>
                </span>
                <hr>
                <small class="text-muted">
                    <i class="fas fa-calendar mr-1"></i> Terdaftar: <?= date('d F Y', strtotime($user->created_at)) ?>
                </small>

                <!-- Form Upload Foto (hidden) -->
                <form id="formUploadFoto" enctype="multipart/form-data" style="display: none;">
                    <?= csrf_field() ?>
                    <input type="file" id="input-foto" name="foto_profil" accept="image/*">
                </form>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil -->
    <div class="col-lg-8">
        <!-- Tab: Info & Password -->
        <div class="card shadow-sm profil-card">
            <div class="card-header p-0">
                <ul class="nav nav-pills nav-justified" id="profil-tab">
                    <li class="nav-item">
                        <a class="nav-link active rounded-0" data-toggle="pill" href="#tab-info" style="border-radius: 12px 0 0 0;">
                            <i class="fas fa-user mr-1"></i> Informasi Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-0" data-toggle="pill" href="#tab-password" style="border-radius: 0 12px 0 0;">
                            <i class="fas fa-key mr-1"></i> Ganti Password
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- Tab Info -->
                    <div class="tab-pane fade show active" id="tab-info">
                        <form id="formProfil">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="nama_lengkap"><i class="fas fa-user mr-1"></i> Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                    value="<?= esc($user->nama_lengkap) ?>" required minlength="3">
                            </div>
                            <div class="form-group">
                                <label for="username"><i class="fas fa-at mr-1"></i> Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?= esc($user->username) ?>" required minlength="3">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-user-tag mr-1"></i> Role</label>
                                <input type="text" class="form-control" value="<?= ucfirst($user->role) ?>" disabled>
                                <small class="text-muted">Role tidak dapat diubah sendiri.</small>
                            </div>
                            <button type="submit" class="btn btn-primary" id="btn-simpan-profil">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <!-- Tab Password -->
                    <div class="tab-pane fade" id="tab-password">
                        <form id="formPassword">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="password_lama"><i class="fas fa-lock mr-1"></i> Password Lama</label>
                                <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                            </div>
                            <div class="form-group">
                                <label for="password_baru"><i class="fas fa-key mr-1"></i> Password Baru</label>
                                <input type="password" class="form-control" id="password_baru" name="password_baru" required minlength="5">
                            </div>
                            <div class="form-group">
                                <label for="konfirmasi_password"><i class="fas fa-key mr-1"></i> Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required minlength="5">
                            </div>
                            <button type="submit" class="btn btn-warning" id="btn-ganti-password">
                                <i class="fas fa-key mr-1"></i> Ganti Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    $(function() {
        // --- Upload Foto Profil ---
        $('#input-foto').on('change', function() {
            var file = this.files[0];
            if (!file) return;

            // Validasi ukuran di client (max 10 MB)
            if (file.size > 10 * 1024 * 1024) {
                AppToast.error('Ukuran file maksimal 10MB.');
                return;
            }

            // Preview langsung
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);

            // Build FormData secara manual (tidak bergantung pada form hidden)
            var formData = new FormData();
            formData.append('foto_profil', file);
            formData.append(csrfName, csrfHash);

            $.ajax({
                url: '<?= base_url('/profil/upload-foto') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        AppToast.success(res.message);
                        // Update preview dengan URL dari server (bukan cache client)
                        if (res.foto_url) {
                            $('#preview-foto').attr('src', res.foto_url + '?t=' + Date.now());
                            // Update foto di sidebar juga
                            $('.user-panel .image img').attr('src', res.foto_url + '?t=' + Date.now());
                        }
                    } else {
                        AppToast.error(res.message);
                    }
                },
                error: function(xhr) {
                    var msg = 'Gagal mengupload foto.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        if (r.message) msg = r.message;
                    } catch (e) {}
                    AppToast.error(msg);
                }
            });

            // Reset input agar bisa upload file yang sama lagi
            $(this).val('');
        });

        // --- Simpan Profil ---
        $('#formProfil').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '<?= base_url('/profil/update') ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                beforeSend: function() {
                    $('#btn-simpan-profil').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                },
                success: function(res) {
                    if (res.status === 'success') {
                        AppToast.success(res.message);
                        setTimeout(function() {
                            location.reload();
                        }, 800);
                    } else {
                        AppToast.error(res.message);
                    }
                },
                error: function() {
                    AppToast.error('Terjadi kesalahan server.');
                },
                complete: function() {
                    $('#btn-simpan-profil').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Perubahan');
                }
            });
        });

        // --- Ganti Password ---
        $('#formPassword').on('submit', function(e) {
            e.preventDefault();
            if ($('#password_baru').val() !== $('#konfirmasi_password').val()) {
                AppToast.error('Konfirmasi password tidak cocok.');
                return;
            }
            $.ajax({
                url: '<?= base_url('/profil/ganti-password') ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                beforeSend: function() {
                    $('#btn-ganti-password').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
                },
                success: function(res) {
                    if (res.status === 'success') {
                        AppToast.success(res.message);
                        $('#formPassword')[0].reset();
                    } else {
                        AppToast.error(res.message);
                    }
                },
                error: function() {
                    AppToast.error('Terjadi kesalahan server.');
                },
                complete: function() {
                    $('#btn-ganti-password').prop('disabled', false).html('<i class="fas fa-key mr-1"></i> Ganti Password');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>