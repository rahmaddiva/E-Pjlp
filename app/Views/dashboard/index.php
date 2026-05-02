<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Info boxes - Statistik Utama Verifikator -->
<div class="row">
    <!-- Total PJLP Terdaftar -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total PJLP</span>
                <span class="info-box-number"><?= $totalPjlp ?? 0 ?></span>
                <small class="text-muted">Pegawai terdaftar</small>
            </div>
        </div>
    </div>

    <!-- Laporan Menunggu Verifikasi -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Menunggu Verifikasi</span>
                <span class="info-box-number"><?= $laporanMenunggu ?? 0 ?></span>
                <small class="text-muted">Perlu ditinjau</small>
            </div>
        </div>
    </div>

    <!-- Laporan Disetujui Bulan Ini -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Disetujui (Bulan Ini)</span>
                <span class="info-box-number"><?= $laporanDisetujui ?? 0 ?></span>
                <small class="text-muted">Laporan terverifikasi</small>
            </div>
        </div>
    </div>

    <!-- Permohonan Dispensasi Menunggu -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-unlock-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Dispensasi Menunggu</span>
                <span class="info-box-number"><?= $dispensasiMenunggu ?? 0 ?></span>
                <small class="text-muted">Permohonan baru</small>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <!-- Grafik / Ringkasan Laporan Bulanan -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-2"></i>Ringkasan Laporan Bulan Ini</h3>
                    <span class="badge badge-primary align-self-center"><?= date('F Y') ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="py-3">
                            <h2 class="font-weight-bold text-warning"><?= $laporanMenunggu ?? 0 ?></h2>
                            <p class="text-muted mb-0"><i class="fas fa-hourglass-half mr-1"></i> Menunggu</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center border-left border-right">
                        <div class="py-3">
                            <h2 class="font-weight-bold text-success"><?= $laporanDisetujui ?? 0 ?></h2>
                            <p class="text-muted mb-0"><i class="fas fa-check mr-1"></i> Disetujui</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="py-3">
                            <h2 class="font-weight-bold text-danger"><?= $laporanDitolak ?? 0 ?></h2>
                            <p class="text-muted mb-0"><i class="fas fa-times mr-1"></i> Ditolak</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center bg-light">
                <a href="<?= base_url('/admin/verifikasi-laporan') ?>" class="text-primary">
                    Lihat Semua Laporan <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Panel Pengaturan Cut-Off -->
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title"><i class="fas fa-calendar-alt mr-2"></i>Pengaturan Cut-Off</h3>
            </div>
            <div class="card-body text-center">
                <div class="py-3">
                    <div class="mb-3">
                        <span class="text-muted">Tanggal Cut-Off Saat Ini</span>
                    </div>
                    <h1 class="display-3 font-weight-bold text-primary"><?= $tglCutoff ?? '25' ?></h1>
                    <p class="text-muted">
                        <?php
                        $today = (int) date('d');
                        $cutoff = (int) ($tglCutoff ?? 25);
                        if ($today > $cutoff): ?>
                            <span class="badge badge-danger px-3 py-2">
                                <i class="fas fa-lock mr-1"></i> TERKUNCI
                            </span>
                        <?php else: ?>
                            <span class="badge badge-success px-3 py-2">
                                <i class="fas fa-lock-open mr-1"></i> TERBUKA
                            </span>
                        <?php endif; ?>
                    </p>
                    <small class="text-muted">
                        Form input PJLP akan otomatis terkunci setelah tanggal <?= $tglCutoff ?? '25' ?> setiap bulan.
                    </small>
                </div>
            </div>
            <div class="card-footer text-center bg-light">
                <a href="<?= base_url('/admin/pengaturan') ?>" class="text-primary">
                    Ubah Pengaturan <i class="fas fa-cog ml-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<!-- Tabel Laporan Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title"><i class="fas fa-list-alt mr-2"></i>Laporan Terbaru (Menunggu Verifikasi)</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Nama PJLP</th>
                            <th>Tanggal</th>
                            <th>Deskripsi Kegiatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($laporanTerbaru)): ?>
                            <?php foreach ($laporanTerbaru as $i => $lap): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($lap->nama_lengkap ?? '-') ?></td>
                                    <td><?= date('d/m/Y', strtotime($lap->tanggal)) ?></td>
                                    <td><?= esc(character_limiter($lap->deskripsi_kegiatan, 50)) ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = [
                                            'menunggu'  => 'badge-warning',
                                            'disetujui' => 'badge-success',
                                            'ditolak'   => 'badge-danger',
                                        ];
                                        $status = $lap->status_paraf ?? 'menunggu';
                                        ?>
                                        <span class="badge <?= $badgeClass[$status] ?? 'badge-secondary' ?>">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('/admin/verifikasi-laporan') ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Tinjau
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada laporan yang menunggu verifikasi.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
