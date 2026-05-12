<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clipboard-list mr-2"></i>Permohonan Dispensasi</h3>
    </div>
    <div class="card-body">
        <table id="tbl-dispensasi-admin" class="table table-bordered table-hover table-sm w-100">
            <thead class="thead-light">
                <tr>
                    <th width="40">No</th>
                    <th>Nama PJLP</th>
                    <th>Periode</th>
                    <th>Alasan</th>
                    <th width="100">Status</th>
                    <th>Batas Waktu</th>
                    <th>Diajukan</th>
                    <th width="90">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Proses Dispensasi -->
<div class="modal fade" id="modalProses" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="formProses">
                <?= csrf_field() ?>
                <input type="hidden" id="proses_id" name="id">
                <input type="hidden" id="proses_aksi" name="aksi">
                <div class="modal-header" id="modal-proses-header">
                    <h5 class="modal-title" id="modal-proses-title">Konfirmasi</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group" id="grup-jam" style="display:none;">
                        <label for="jam_dispensasi">Durasi Dispensasi (jam)</label>
                        <input type="number" class="form-control" id="jam_dispensasi" name="jam_dispensasi" value="24" min="1" max="168">
                        <small class="text-muted">Maks. 168 jam (7 hari).</small>
                    </div>
                    <p class="mb-0 text-sm" id="konfirmasi-text">Apakah Anda yakin?</p>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" id="btn-konfirmasi-proses">Konfirmasi</button>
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
    var table = $('#tbl-dispensasi-admin').DataTable({
        processing: true,
        serverSide: true,
        ajax: '<?= base_url('/admin/dispensasi/data') ?>',
        columns: [
            { data: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'nama' },
            { data: 'bulan_tahun' },
            { data: 'alasan' },
            { data: 'status', className: 'text-center' },
            { data: 'batas_waktu' },
            { data: 'created_at' },
            { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[6, 'desc']],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        responsive: true,
    });

    // Buka modal proses
    $(document).on('click', '.btn-proses', function() {
        var id = $(this).data('id');
        var aksi = $(this).data('aksi');
        $('#proses_id').val(id);
        $('#proses_aksi').val(aksi);

        if (aksi === 'disetujui') {
            $('#modal-proses-header').removeClass('bg-danger').addClass('bg-success text-white');
            $('#modal-proses-title').text('Setujui Dispensasi');
            $('#btn-konfirmasi-proses').removeClass('btn-danger').addClass('btn-success').text('Setujui');
            $('#grup-jam').show();
            $('#konfirmasi-text').text('Tentukan durasi buka kunci form input:');
        } else {
            $('#modal-proses-header').removeClass('bg-success').addClass('bg-danger text-white');
            $('#modal-proses-title').text('Tolak Dispensasi');
            $('#btn-konfirmasi-proses').removeClass('btn-success').addClass('btn-danger').text('Tolak');
            $('#grup-jam').hide();
            $('#konfirmasi-text').text('Yakin ingin menolak permohonan dispensasi ini?');
        }
        $('#modalProses').modal('show');
    });

    // Submit proses
    $('#formProses').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= base_url('/admin/dispensasi/proses') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                $('#modalProses').modal('hide');
                if (res.status === 'success') {
                    table.ajax.reload();
                    AppToast.success(res.message);
                } else {
                    AppToast.error(res.message);
                }
            },
            error: function() { AppToast.error('Terjadi kesalahan server.'); }
        });
    });
});
</script>
<?= $this->endSection() ?>
