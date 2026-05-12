<?= $this->extend('layouts/main') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-2"></i>Data Pengguna</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalPengguna" id="btn-tambah">
                <i class="fas fa-user-plus mr-1"></i> Tambah Pengguna
            </button>
        </div>
    </div>
    <div class="card-body">
        <table id="tbl-pengguna" class="table table-bordered table-hover table-sm w-100">
            <thead class="thead-light">
                <tr>
                    <th width="40">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th width="110">Role</th>
                    <th width="100">Terdaftar</th>
                    <th width="90">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit Pengguna -->
<div class="modal fade" id="modalPengguna" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formPengguna">
                <?= csrf_field() ?>
                <input type="hidden" id="edit_id" name="edit_id" value="">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalPenggunaTitle"><i class="fas fa-user-plus mr-1"></i> Tambah Pengguna</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required minlength="3">
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required minlength="3">
                    </div>
                    <div class="form-group">
                        <label for="password">Password <small class="text-muted" id="password-hint">(wajib diisi)</small></label>
                        <input type="password" class="form-control" id="password" name="password" minlength="5">
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="pjlp">PJLP (Pegawai)</option>
                            <option value="verifikator">Verifikator (Admin)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan-pengguna"><i class="fas fa-save mr-1"></i> Simpan</button>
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
    var table = $('#tbl-pengguna').DataTable({
        processing: true,
        serverSide: true,
        ajax: '<?= base_url('/admin/pengguna/data') ?>',
        columns: [
            { data: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'nama' },
            { data: 'username' },
            { data: 'role', className: 'text-center' },
            { data: 'created' },
            { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[0, 'asc']],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        responsive: true,
    });

    // Reset modal saat buka untuk tambah
    $('#btn-tambah').on('click', function() {
        $('#edit_id').val('');
        $('#formPengguna')[0].reset();
        $('#modalPenggunaTitle').html('<i class="fas fa-user-plus mr-1"></i> Tambah Pengguna');
        $('#password').attr('required', true);
        $('#password-hint').text('(wajib diisi)');
    });

    // Edit pengguna
    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        $('#edit_id').val(id);
        $('#nama_lengkap').val($(this).data('nama'));
        $('#username').val($(this).data('username'));
        $('#role').val($(this).data('role'));
        $('#password').val('').removeAttr('required');
        $('#password-hint').text('(kosongkan jika tidak diubah)');
        $('#modalPenggunaTitle').html('<i class="fas fa-user-edit mr-1"></i> Edit Pengguna');
        $('#modalPengguna').modal('show');
    });

    // Simpan / Update
    $('#formPengguna').on('submit', function(e) {
        e.preventDefault();
        var editId = $('#edit_id').val();
        var url = editId
            ? '<?= base_url('/admin/pengguna/update/') ?>' + editId
            : '<?= base_url('/admin/pengguna/simpan') ?>';

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('#btn-simpan-pengguna').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            },
            success: function(res) {
                if (res.status === 'success') {
                    $('#modalPengguna').modal('hide');
                    table.ajax.reload();
                    AppToast.success(res.message);
                } else {
                    AppToast.error(res.message);
                }
            },
            error: function() { AppToast.error('Terjadi kesalahan server.'); },
            complete: function() {
                $('#btn-simpan-pengguna').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    // Hapus pengguna
    $(document).on('click', '.btn-hapus', function() {
        var id = $(this).data('id');
        if (confirm('Yakin ingin menghapus pengguna ini?')) {
            $.ajax({
                url: '<?= base_url('/admin/pengguna/hapus/') ?>' + id,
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
