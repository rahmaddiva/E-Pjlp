<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<style>
    .filter-card { border-radius: 10px; background: #f8f9fa; }
    .filter-card .form-control { border-radius: 6px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Alert Status Cut-Off -->
<?php if (!$canInput): ?>
<div class="alert alert-warning">
    <i class="fas fa-lock mr-2"></i>
    <strong>Form terkunci!</strong> Periode input sudah melewati tanggal cut-off (<?= $tglCutoff ?>).
    <a href="<?= base_url('/dispensasi') ?>" class="alert-link ml-1">Ajukan dispensasi →</a>
</div>
<?php endif; ?>

<!-- Filter Section -->
<div class="card shadow-sm filter-card mb-3">
    <div class="card-body py-3">
        <div class="d-flex align-items-end flex-wrap" style="gap: 10px;">
            <div>
                <label class="mb-1 small font-weight-bold"><i class="fas fa-calendar mr-1"></i>Bulan</label>
                <select class="form-control form-control-sm" id="filter-bulan" style="width: 140px;">
                    <option value="">Semua Bulan</option>
                    <?php 
                    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= $i ?>"><?= $namaBulan[$i] ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="mb-1 small font-weight-bold"><i class="fas fa-calendar-alt mr-1"></i>Tahun</label>
                <select class="form-control form-control-sm" id="filter-tahun" style="width: 110px;">
                    <option value="">Semua Tahun</option>
                    <?php for ($y = (int)date('Y'); $y >= (int)date('Y') - 2; $y--): ?>
                    <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="mb-1 small font-weight-bold"><i class="fas fa-flag mr-1"></i>Status</label>
                <select class="form-control form-control-sm" id="filter-status" style="width: 130px;">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div>
                <button class="btn btn-sm btn-primary" id="btn-filter" title="Terapkan Filter">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                <button class="btn btn-sm btn-outline-secondary" id="btn-reset" title="Reset">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
            <div class="ml-auto">
                <button class="btn btn-sm btn-danger" id="btn-cetak-pdf" title="Cetak Laporan PDF">
                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm" style="border-radius: 10px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt mr-2"></i>Data Laporan Kinerja</h3>
        <div class="card-tools">
            <?php if ($canInput): ?>
            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalTambah" id="btn-tambah-laporan">
                <i class="fas fa-plus mr-1"></i> Input Laporan
            </button>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <table id="tbl-laporan" class="table table-bordered table-hover table-sm w-100">
            <thead class="thead-light">
                <tr>
                    <th width="40">No</th>
                    <th>Hari, Tanggal</th>
                    <th>Deskripsi Kegiatan</th>
                    <th width="70">Foto</th>
                    <th width="100">Status</th>
                    <th>Catatan Verifikator</th>
                    <th width="50">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Tambah Laporan -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 10px;">
            <form id="formTambahLaporan" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle mr-1"></i> Input Laporan Kinerja</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tanggal"><i class="fas fa-calendar-day mr-1"></i> Tanggal Kegiatan</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" max="<?= date('Y-m-d') ?>" required>
                        <small class="text-muted">Pilih tanggal kegiatan yang tidak melebihi hari ini dan bukan Sabtu/Minggu.</small>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi_kegiatan"><i class="fas fa-pen mr-1"></i> Deskripsi Kegiatan</label>
                        <textarea class="form-control" id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="4" placeholder="Jelaskan kegiatan yang dilakukan..." required minlength="10"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="foto_dukung"><i class="fas fa-camera mr-1"></i> Foto Dokumentasi</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="foto_dukung" name="foto_dukung" accept="image/*,.heic,.heif">
                            <label class="custom-file-label" for="foto_dukung">Pilih foto...</label>
                        </div>
                        <small class="text-muted">Maks. 2MB (JPG, PNG, GIF, HEIC/HEIF).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cetak PDF -->
<div class="modal fade" id="modalCetak" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-file-pdf mr-1"></i> Cetak Laporan PDF</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Pilih periode laporan yang ingin dicetak:</p>
                <div class="form-group">
                    <label class="font-weight-bold">Bulan</label>
                    <select class="form-control" id="cetak-bulan">
                        <option value="">Semua Bulan</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>"><?= $namaBulan[$i] ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Tahun</label>
                    <select class="form-control" id="cetak-tahun">
                        <option value="">Semua Tahun</option>
                        <?php for ($y = (int)date('Y'); $y >= (int)date('Y') - 2; $y--): ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <hr>
                <p class="mb-2 text-muted small"><i class="fas fa-info-circle mr-1"></i>Opsional: filter rentang tanggal spesifik</p>
                <div class="form-group">
                    <label class="font-weight-bold">Tanggal Dari</label>
                    <input type="date" class="form-control" id="cetak-tgl-dari">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="cetak-tgl-sampai">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a href="#" class="btn btn-danger" id="btn-download-pdf" target="_blank">
                    <i class="fas fa-download mr-1"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<!-- DataTables -->
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<!-- bs-custom-file-input -->
<script src="<?= base_url('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js"></script>

<script>
$(function() {
    bsCustomFileInput.init();

    // DataTable Server-Side dengan filter
    var table = $('#tbl-laporan').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= base_url('/laporan-kinerja/data') ?>',
            data: function(d) {
                d.filter_bulan  = $('#filter-bulan').val();
                d.filter_tahun  = $('#filter-tahun').val();
                d.filter_status = $('#filter-status').val();
            }
        },
        columns: [
            { data: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'tanggal' },
            { data: 'deskripsi' },
            { data: 'foto', orderable: false, searchable: false, className: 'text-center' },
            { data: 'status', className: 'text-center' },
            { data: 'catatan' },
            { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[1, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        responsive: true,
    });

    // Filter buttons
    $('#btn-filter').on('click', function() {
        table.ajax.reload();
    });

    $('#btn-reset').on('click', function() {
        $('#filter-bulan').val('');
        $('#filter-tahun').val('');
        $('#filter-status').val('');
        table.ajax.reload();
    });

    // --- Cetak PDF ---
    $('#btn-cetak-pdf').on('click', function() {
        // Sinkronkan nilai filter ke modal cetak
        var b = $('#filter-bulan').val();
        var t = $('#filter-tahun').val();
        $('#cetak-bulan').val(b ? b.toString().padStart(2, '0') : '');
        $('#cetak-tahun').val(t || '');
        updatePdfLink();
        $('#modalCetak').modal('show');
    });

    // Update PDF link saat bulan/tahun/tanggal berubah
    $('#cetak-bulan, #cetak-tahun, #cetak-tgl-dari, #cetak-tgl-sampai').on('change', updatePdfLink);

    function updatePdfLink() {
        var bulan = $('#cetak-bulan').val();
        var tahun = $('#cetak-tahun').val();
        var tglDari = $('#cetak-tgl-dari').val();
        var tglSampai = $('#cetak-tgl-sampai').val();
        var params = [];
        if (bulan) params.push('bulan=' + encodeURIComponent(bulan));
        if (tahun) params.push('tahun=' + encodeURIComponent(tahun));
        if (tglDari) params.push('tgl_dari=' + encodeURIComponent(tglDari));
        if (tglSampai) params.push('tgl_sampai=' + encodeURIComponent(tglSampai));
        var url = '<?= base_url('/laporan-kinerja/cetak-pdf') ?>' + (params.length ? '?' + params.join('&') : '');
        $('#btn-download-pdf').attr('href', url);
    }

    // Simpan Laporan via AJAX
    $('#formTambahLaporan').on('submit', async function(e) {
        e.preventDefault();
        var fileInput = document.getElementById('foto_dukung');
        var file = fileInput.files[0];

        if (file && isHeicFile(file)) {
            if (typeof heic2any === 'undefined') {
                AppToast.error('Konversi HEIC belum tersedia. Silakan unggah foto JPG atau PNG.');
                return;
            }

            $('#btn-simpan').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengonversi HEIC...');

            try {
                var convertedBlob = await heic2any({
                    blob: file,
                    toType: 'image/jpeg',
                    quality: 0.8
                });
                var convertedFile = new File(
                    [convertedBlob],
                    file.name.replace(/\.(heic|heif)$/i, '.jpg'),
                    { type: 'image/jpeg' }
                );
                var dataTransfer = new DataTransfer();
                dataTransfer.items.add(convertedFile);
                fileInput.files = dataTransfer.files;
                $('.custom-file-label').text(convertedFile.name);
            } catch (err) {
                AppToast.error('Gagal mengonversi foto HEIC. Silakan unggah foto JPG atau PNG.');
                $('#btn-simpan').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                return;
            }
        }

        var formData = new FormData(this);
        $.ajax({
            url: '<?= base_url('/laporan-kinerja/simpan') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: function() {
                formData.set(csrfName, csrfHash);
                $('#btn-simpan').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            },
            success: function(res) {
                if (res.status === 'success') {
                    $('#modalTambah').modal('hide');
                    $('#formTambahLaporan')[0].reset();
                    $('.custom-file-label').text('Pilih foto...');
                    table.ajax.reload();
                    AppToast.success(res.message);
                } else {
                    AppToast.error(res.message);
                }

                updateCsrfToken(res.csrf);
            },
            error: function(xhr) {
                if (xhr.status === 403) {
                    AppToast.error('Sesi keamanan form kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.');
                    return;
                }

                AppToast.error('Terjadi kesalahan server.');
            },
            complete: function() {
                $('#btn-simpan').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    function isHeicFile(file) {
        return file.type === 'image/heic'
            || file.type === 'image/heif'
            || /\.(heic|heif)$/i.test(file.name);
    }

    function updateCsrfToken(token) {
        if (!token) return;

        csrfHash = token;
        $('meta[name="<?= csrf_token() ?>"]').attr('content', token);
        $('input[name="<?= csrf_token() ?>"]').val(token);
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': token
            }
        });
    }

    // Hapus Laporan
    $(document).on('click', '.btn-hapus', function() {
        var id = $(this).data('id');
        if (confirm('Yakin ingin menghapus laporan ini?')) {
            $.ajax({
                url: '<?= base_url('/laporan-kinerja/hapus/') ?>' + id,
                type: 'DELETE',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        table.ajax.reload();
                        AppToast.success(res.message);
                    } else {
                        AppToast.error(res.message);
                    }
                },
                error: function() { AppToast.error('Terjadi kesalahan server.'); }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>
