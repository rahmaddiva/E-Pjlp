<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Form Pengaturan Cut-Off -->
    <div class="col-lg-6">
        <div class="card shadow-sm card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-alt mr-2"></i>Pengaturan Tanggal Cut-Off</h3>
            </div>
            <form id="formPengaturan">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="form-group">
                        <label for="tgl_cutoff"><i class="fas fa-clock mr-1"></i> Tanggal Cut-Off</label>
                        <input type="number" class="form-control" id="tgl_cutoff" name="tgl_cutoff" 
                               value="<?= $settings['tgl_cutoff'] ?? '25' ?>" min="1" max="31" required>
                        <small class="text-muted">Form input PJLP akan otomatis terkunci setelah tanggal ini setiap bulan.</small>
                    </div>
                    <div class="form-group">
                        <label for="nama_instansi"><i class="fas fa-building mr-1"></i> Nama Instansi</label>
                        <input type="text" class="form-control" id="nama_instansi" name="nama_instansi" 
                               value="<?= esc($settings['nama_instansi'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="nama_aplikasi"><i class="fas fa-desktop mr-1"></i> Nama Aplikasi</label>
                        <input type="text" class="form-control" id="nama_aplikasi" name="nama_aplikasi" 
                               value="<?= esc($settings['nama_aplikasi'] ?? '') ?>">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" id="btn-simpan-setting">
                        <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Status Cut-Off -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Status Saat Ini</h3>
            </div>
            <div class="card-body">
                <?php
                $today = (int) date('d');
                $cutoff = (int) ($settings['tgl_cutoff'] ?? 25);
                $isLocked = $today > $cutoff;
                ?>
                <div class="text-center py-4">
                    <h1 class="display-3 font-weight-bold text-primary"><?= $cutoff ?></h1>
                    <p class="text-muted mb-3">Tanggal Cut-Off Bulanan</p>
                    <?php if ($isLocked): ?>
                        <span class="badge badge-danger px-4 py-2" style="font-size:1rem;">
                            <i class="fas fa-lock mr-1"></i> TERKUNCI
                        </span>
                        <p class="text-muted mt-2"><small>Form input PJLP saat ini terkunci (hari ini tanggal <?= $today ?>)</small></p>
                    <?php else: ?>
                        <span class="badge badge-success px-4 py-2" style="font-size:1rem;">
                            <i class="fas fa-lock-open mr-1"></i> TERBUKA
                        </span>
                        <p class="text-muted mt-2"><small>Sisa <?= $cutoff - $today ?> hari sebelum terkunci</small></p>
                    <?php endif; ?>
                </div>

                <hr>

                <div class="callout callout-info">
                    <h6>Cara Kerja Cut-Off</h6>
                    <ul class="pl-3 mb-0" style="font-size:0.85rem;">
                        <li>Setiap bulan, form input otomatis terkunci setelah melewati tanggal cut-off.</li>
                        <li>PJLP yang terlambat bisa mengajukan permohonan dispensasi.</li>
                        <li>Admin menyetujui dispensasi dengan memberikan batas waktu (jam).</li>
                        <li>Setelah batas waktu habis, form otomatis terkunci kembali.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
$(function() {
    $('#formPengaturan').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= base_url('/admin/pengaturan/simpan') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('#btn-simpan-setting').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            },
            success: function(res) {
                if (res.status === 'success') {
                    AppToast.success(res.message);
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    AppToast.error(res.message);
                }
            },
            error: function() { AppToast.error('Terjadi kesalahan server.'); },
            complete: function() {
                $('#btn-simpan-setting').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Pengaturan');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
