<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if ($isCutoffLocked): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle mr-2"></i>
    Periode input telah melewati tanggal cut-off (<?= $tglCutoff ?>). Anda dapat mengajukan dispensasi di bawah ini.
</div>
<?php endif; ?>

<div class="row">
    <!-- Tabel Riwayat Dispensasi -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clipboard-list mr-2"></i>Riwayat Permohonan Dispensasi</h3>
            </div>
            <div class="card-body">
                <table id="tbl-dispensasi" class="table table-bordered table-hover table-sm w-100">
                    <thead class="thead-light">
                        <tr>
                            <th width="40">No</th>
                            <th>Periode</th>
                            <th>Alasan</th>
                            <th width="100">Status</th>
                            <th>Batas Waktu</th>
                            <th>Diajukan</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Ajukan Dispensasi -->
    <div class="col-lg-4">
        <div class="card shadow-sm card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-paper-plane mr-2"></i>Ajukan Dispensasi</h3>
            </div>
            <form id="formDispensasi">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="form-group">
                        <label>Periode</label>
                        <input type="text" class="form-control" value="<?= date('F Y') ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="alasan"><i class="fas fa-pen mr-1"></i> Alasan Permohonan</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="4" placeholder="Jelaskan alasan Anda membutuhkan dispensasi..." required minlength="10"></textarea>
                        <small class="text-muted">Minimal 10 karakter.</small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-block" id="btn-ajukan">
                        <i class="fas fa-paper-plane mr-1"></i> Ajukan Dispensasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>

<script>
$(function() {
    var table = $('#tbl-dispensasi').DataTable({
        processing: true,
        serverSide: true,
        ajax: '<?= base_url('/dispensasi/data') ?>',
        columns: [
            { data: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'bulan_tahun' },
            { data: 'alasan' },
            { data: 'status', className: 'text-center' },
            { data: 'batas_waktu' },
            { data: 'created_at' }
        ],
        order: [[5, 'desc']],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        responsive: true,
    });

    // Ajukan Dispensasi
    $('#formDispensasi').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= base_url('/dispensasi/ajukan') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('#btn-ajukan').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...');
            },
            success: function(res) {
                if (res.status === 'success') {
                    $('#formDispensasi')[0].reset();
                    table.ajax.reload();
                    AppToast.success(res.message);
                } else {
                    AppToast.error(res.message);
                }
            },
            error: function() { AppToast.error('Terjadi kesalahan server.'); },
            complete: function() {
                $('#btn-ajukan').prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Ajukan Dispensasi');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
