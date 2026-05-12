<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<style>
/* Card PJLP */
.pjlp-card {
    cursor: pointer;
    transition: all 0.25s ease;
    border: 2px solid transparent;
    border-radius: 12px;
}
.pjlp-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,.12);
    border-color: #007bff;
}
.pjlp-card.active {
    border-color: #007bff;
    box-shadow: 0 4px 20px rgba(0,123,255,.2);
}
.pjlp-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e9ecef;
}
.stat-mini { font-size: 0.75rem; }
.stat-mini .badge { font-size: 0.7rem; padding: 3px 8px; }

/* Detail Panel */
.detail-panel { display: none; }
.detail-panel.show { display: block; }
.laporan-item {
    border-left: 3px solid #dee2e6;
    padding: 12px 16px;
    margin-bottom: 8px;
    border-radius: 0 8px 8px 0;
    background: #f8f9fa;
    transition: all 0.2s ease;
}
.laporan-item:hover { background: #e9ecef; }
.laporan-item.status-menunggu { border-left-color: #ffc107; }
.laporan-item.status-disetujui { border-left-color: #28a745; }
.laporan-item.status-ditolak { border-left-color: #dc3545; }

/* Checkbox styling */
.laporan-check { width: 18px; height: 18px; cursor: pointer; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Panel Kiri: Daftar PJLP Cards -->
    <div class="col-lg-4">
        <div class="card shadow-sm" style="border-radius: 12px;">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-users mr-2"></i>Pegawai PJLP</h3>
                <span class="badge badge-primary float-right"><?= date('F Y') ?></span>
            </div>
            <div class="card-body p-2">
                <!-- Search PJLP -->
                <div class="px-2 pb-2">
                    <input type="text" id="searchPjlp" class="form-control form-control-sm" placeholder="🔍 Cari nama pegawai...">
                </div>

                <div id="pjlp-list" style="max-height: 65vh; overflow-y: auto;">
                    <?php if (empty($pjlpList)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada pegawai PJLP.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pjlpList as $pjlp): ?>
                        <div class="pjlp-card card mb-2 mx-2" 
                             data-userid="<?= $pjlp->id ?>" 
                             data-nama="<?= esc($pjlp->nama_lengkap) ?>">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <img src="<?= !empty($pjlp->foto_profil) ? base_url('uploads/profil/' . $pjlp->foto_profil) : base_url('assets/dist/img/user2-160x160.jpg') ?>" 
                                         class="pjlp-avatar mr-3" alt="<?= esc($pjlp->nama_lengkap) ?>">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 font-weight-bold"><?= esc($pjlp->nama_lengkap) ?></h6>
                                        <div class="stat-mini">
                                            <span class="badge badge-warning" title="Menunggu"><?= $pjlp->menunggu ?> <i class="fas fa-clock"></i></span>
                                            <span class="badge badge-success" title="Disetujui"><?= $pjlp->disetujui ?> <i class="fas fa-check"></i></span>
                                            <span class="badge badge-danger" title="Ditolak"><?= $pjlp->ditolak ?> <i class="fas fa-times"></i></span>
                                            <span class="badge badge-secondary ml-1" title="Total"><?= $pjlp->total ?> total</span>
                                        </div>
                                    </div>
                                    <?php if ($pjlp->menunggu > 0): ?>
                                    <span class="badge badge-pill badge-warning ml-2" style="font-size: 1rem;"><?= $pjlp->menunggu ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Detail Laporan Pegawai -->
    <div class="col-lg-8">
        <!-- Placeholder saat belum pilih pegawai -->
        <div id="placeholder-panel" class="card shadow-sm" style="border-radius: 12px;">
            <div class="card-body text-center py-5">
                <i class="fas fa-hand-pointer fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Pilih pegawai PJLP</h5>
                <p class="text-muted">Klik salah satu card di sebelah kiri untuk melihat detail laporan kinerja.</p>
            </div>
        </div>

        <!-- Panel Detail (muncul setelah klik card) -->
        <div id="detail-panel" class="detail-panel">
            <div class="card shadow-sm" style="border-radius: 12px;">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-file-alt mr-2"></i>
                            Laporan <strong id="detail-nama"></strong>
                        </h3>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <!-- Batch Approve -->
                            <button class="btn btn-sm btn-success" id="btn-batch-approve" style="display: none;" title="Setujui yang dipilih">
                                <i class="fas fa-check-double mr-1"></i> Setujui (<span id="batch-count">0</span>)
                            </button>
                        </div>
                    </div>
                    <!-- Filter Row -->
                    <div class="d-flex mt-2 flex-wrap" style="gap: 8px;">
                        <select class="form-control form-control-sm" id="filter-status" style="width: 140px;">
                            <option value="">Semua Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                        <input type="date" class="form-control form-control-sm" id="filter-tgl-dari" style="width: 150px;" title="Dari tanggal">
                        <input type="date" class="form-control form-control-sm" id="filter-tgl-sampai" style="width: 150px;" title="Sampai tanggal">
                        <button class="btn btn-sm btn-outline-secondary" id="btn-filter" title="Terapkan Filter">
                            <i class="fas fa-filter"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" id="btn-reset-filter" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </button>
                        <label class="ml-auto mb-0 d-flex align-items-center" style="cursor: pointer; font-size: 0.85rem;">
                            <input type="checkbox" id="select-all-menunggu" class="mr-1"> Pilih semua menunggu
                        </label>
                    </div>
                </div>
                <div class="card-body" style="max-height: 60vh; overflow-y: auto;">
                    <div id="laporan-list">
                        <div class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                            <p class="text-muted mt-2">Memuat data...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Paraf (Setujui/Tolak satu laporan) -->
<div class="modal fade" id="modalParaf" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius: 12px;">
            <form id="formParaf">
                <?= csrf_field() ?>
                <input type="hidden" id="paraf_id" name="id">
                <input type="hidden" id="paraf_aksi" name="aksi">
                <div class="modal-header" id="modal-paraf-header">
                    <h5 class="modal-title" id="modal-paraf-title">Konfirmasi</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="paraf-detail-info" class="mb-3 p-2 bg-light rounded" style="font-size: 0.85rem;"></div>
                    <div class="form-group mb-0">
                        <label for="catatan">Catatan <small class="text-muted">(opsional)</small></label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="2" placeholder="Tulis catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" id="btn-konfirmasi-paraf">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Batch Approve -->
<div class="modal fade" id="modalBatch" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius: 12px;">
            <form id="formBatch">
                <?= csrf_field() ?>
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-double mr-1"></i> Batch Setujui</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Anda akan menyetujui <strong id="batch-confirm-count">0</strong> laporan sekaligus.</p>
                    <div class="form-group mb-0">
                        <label for="batch-catatan">Catatan <small class="text-muted">(opsional)</small></label>
                        <textarea class="form-control" id="batch-catatan" name="catatan" rows="2" placeholder="Catatan batch..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success" id="btn-konfirmasi-batch"><i class="fas fa-check-double mr-1"></i> Setujui Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
$(function() {
    var currentUserId = null;
    var selectedIds = [];

    // --- Search PJLP ---
    $('#searchPjlp').on('input', function() {
        var q = $(this).val().toLowerCase();
        $('.pjlp-card').each(function() {
            var nama = $(this).data('nama').toLowerCase();
            $(this).toggle(nama.indexOf(q) > -1);
        });
    });

    // --- Klik Card PJLP ---
    $(document).on('click', '.pjlp-card', function() {
        currentUserId = $(this).data('userid');
        $('.pjlp-card').removeClass('active');
        $(this).addClass('active');

        $('#detail-nama').text($(this).data('nama'));
        $('#placeholder-panel').hide();
        $('#detail-panel').addClass('show');

        loadDetail();
    });

    // --- Load Detail Laporan ---
    function loadDetail() {
        if (!currentUserId) return;
        selectedIds = [];
        updateBatchBtn();

        var params = {
            status: $('#filter-status').val(),
            tgl_dari: $('#filter-tgl-dari').val(),
            tgl_sampai: $('#filter-tgl-sampai').val()
        };

        $('#laporan-list').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i></div>');

        $.getJSON('<?= base_url('/admin/verifikasi-laporan/detail/') ?>' + currentUserId, params, function(res) {
            if (res.status !== 'success' || res.data.length === 0) {
                $('#laporan-list').html('<div class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2"></i><p>Tidak ada laporan ditemukan.</p></div>');
                return;
            }

            var html = '';
            res.data.forEach(function(r) {
                var badgeMap = {menunggu: 'warning', disetujui: 'success', ditolak: 'danger'};
                var status = r.status_paraf || 'menunggu';
                var badge = '<span class="badge badge-' + (badgeMap[status]||'secondary') + '">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';

                var foto = '';
                if (r.foto_dukung) {
                    foto = '<a href="<?= base_url('uploads/laporan/') ?>' + r.foto_dukung + '" target="_blank" class="btn btn-xs btn-outline-info ml-1"><i class="fas fa-image"></i></a>';
                }

                var checkbox = '';
                if (status === 'menunggu') {
                    checkbox = '<input type="checkbox" class="laporan-check mr-2" data-id="' + r.id + '">';
                }

                var aksi = '';
                if (status === 'menunggu') {
                    aksi = '<div class="btn-group btn-group-sm ml-auto">'
                        + '<button class="btn btn-outline-success btn-paraf" data-id="' + r.id + '" data-aksi="disetujui" data-tanggal="' + r.tanggal + '" title="Setujui"><i class="fas fa-check"></i></button>'
                        + '<button class="btn btn-outline-danger btn-paraf" data-id="' + r.id + '" data-aksi="ditolak" data-tanggal="' + r.tanggal + '" title="Tolak"><i class="fas fa-times"></i></button>'
                        + '</div>';
                } else {
                    aksi = '<small class="text-muted ml-auto">' + (r.catatan_verifikator || '') + '</small>';
                }

                // Format date
                var tgl = new Date(r.tanggal);
                var tglStr = tgl.toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'});

                html += '<div class="laporan-item status-' + status + '">'
                    + '<div class="d-flex align-items-center">'
                    + checkbox
                    + '<div class="mr-3">'
                    + '<strong>' + tglStr + '</strong> ' + badge + foto
                    + '<div class="text-muted mt-1" style="font-size:0.85rem;">' + (r.deskripsi_kegiatan || '-') + '</div>'
                    + '</div>'
                    + aksi
                    + '</div>'
                    + '</div>';
            });

            $('#laporan-list').html(html);
        });
    }

    // --- Filter ---
    $('#btn-filter').on('click', function() { loadDetail(); });
    $('#btn-reset-filter').on('click', function() {
        $('#filter-status').val('');
        $('#filter-tgl-dari').val('');
        $('#filter-tgl-sampai').val('');
        loadDetail();
    });

    // --- Checkbox Selection ---
    $(document).on('change', '.laporan-check', function() {
        var id = $(this).data('id');
        if ($(this).is(':checked')) {
            if (selectedIds.indexOf(id) === -1) selectedIds.push(id);
        } else {
            selectedIds = selectedIds.filter(function(x) { return x !== id; });
        }
        updateBatchBtn();
    });

    // Select all menunggu
    $('#select-all-menunggu').on('change', function() {
        var checked = $(this).is(':checked');
        $('.laporan-check').prop('checked', checked).trigger('change');
    });

    function updateBatchBtn() {
        var count = selectedIds.length;
        $('#batch-count').text(count);
        $('#btn-batch-approve').toggle(count > 0);
    }

    // --- Paraf (satu laporan) ---
    $(document).on('click', '.btn-paraf', function() {
        var id = $(this).data('id');
        var aksi = $(this).data('aksi');
        var tanggal = $(this).data('tanggal');
        $('#paraf_id').val(id);
        $('#paraf_aksi').val(aksi);
        $('#catatan').val('');
        $('#paraf-detail-info').html('<strong>Tanggal:</strong> ' + tanggal);

        if (aksi === 'disetujui') {
            $('#modal-paraf-header').removeClass('bg-danger').addClass('bg-success text-white');
            $('#modal-paraf-title').text('Setujui Laporan');
            $('#btn-konfirmasi-paraf').removeClass('btn-danger').addClass('btn-success').text('Setujui');
        } else {
            $('#modal-paraf-header').removeClass('bg-success').addClass('bg-danger text-white');
            $('#modal-paraf-title').text('Tolak Laporan');
            $('#btn-konfirmasi-paraf').removeClass('btn-success').addClass('btn-danger').text('Tolak');
        }
        $('#modalParaf').modal('show');
    });

    $('#formParaf').on('submit', function(e) {
        e.preventDefault();
        $.post('<?= base_url('/admin/verifikasi-laporan/paraf') ?>', $(this).serialize(), function(res) {
            $('#modalParaf').modal('hide');
            if (res.status === 'success') {
                AppToast.success(res.message);
                loadDetail();
                // Reload page to refresh card stats
                setTimeout(function() { location.reload(); }, 800);
            } else {
                AppToast.error(res.message);
            }
        }, 'json');
    });

    // --- Batch Approve ---
    $('#btn-batch-approve').on('click', function() {
        $('#batch-confirm-count').text(selectedIds.length);
        $('#batch-catatan').val('');
        $('#modalBatch').modal('show');
    });

    $('#formBatch').on('submit', function(e) {
        e.preventDefault();
        var catatan = $('#batch-catatan').val();

        $.ajax({
            url: '<?= base_url('/admin/verifikasi-laporan/batch-approve') ?>',
            type: 'POST',
            data: { ids: selectedIds, catatan: catatan, <?= csrf_token() ?>: '<?= csrf_hash() ?>' },
            dataType: 'json',
            beforeSend: function() {
                $('#btn-konfirmasi-batch').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
            },
            success: function(res) {
                $('#modalBatch').modal('hide');
                if (res.status === 'success') {
                    AppToast.success(res.message);
                    selectedIds = [];
                    updateBatchBtn();
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    AppToast.error(res.message);
                }
            },
            error: function() { AppToast.error('Terjadi kesalahan server.'); },
            complete: function() {
                $('#btn-konfirmasi-batch').prop('disabled', false).html('<i class="fas fa-check-double mr-1"></i> Setujui Semua');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
