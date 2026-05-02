<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Info boxes - Statistik PJLP -->
<div class="row">
    <!-- Total Laporan Bulan Ini -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-file-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Laporan Bulan Ini</span>
                <span class="info-box-number"><?= $totalLaporan ?? 0 ?></span>
                <small class="text-muted">Total kegiatan</small>
            </div>
        </div>
    </div>

    <!-- Laporan Disetujui -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Disetujui</span>
                <span class="info-box-number"><?= $laporanDisetujui ?? 0 ?></span>
                <small class="text-muted">Sudah diverifikasi</small>
            </div>
        </div>
    </div>

    <!-- Laporan Ditolak -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Ditolak</span>
                <span class="info-box-number"><?= $laporanDitolak ?? 0 ?></span>
                <small class="text-muted">Perlu perbaikan</small>
            </div>
        </div>
    </div>

    <!-- Status Cut-Off -->
    <div class="col-12 col-sm-6 col-md-3">
        <?php
        $today = (int) date('d');
        $cutoff = (int) ($tglCutoff ?? 25);
        // Cek apakah ada dispensasi aktif untuk user ini
        $isCutoffLocked = $today > $cutoff;
        $hasDispensasi = isset($dispensasiAktif) && $dispensasiAktif;
        ?>
        <div class="info-box mb-3 shadow-sm">
            <span class="info-box-icon bg-<?= $isCutoffLocked && !$hasDispensasi ? 'danger' : 'success' ?> elevation-1">
                <i class="fas fa-<?= $isCutoffLocked && !$hasDispensasi ? 'lock' : 'lock-open' ?>"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Status Form Input</span>
                <span class="info-box-number">
                    <?php if ($isCutoffLocked && !$hasDispensasi): ?>
                        <span class="text-danger">Terkunci</span>
                    <?php elseif ($isCutoffLocked && $hasDispensasi): ?>
                        <span class="text-warning">Dispensasi Aktif</span>
                    <?php else: ?>
                        <span class="text-success">Terbuka</span>
                    <?php endif; ?>
                </span>
                <small class="text-muted">Cut-off tanggal <?= $cutoff ?></small>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <!-- Ringkasan Laporan -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>Laporan Saya — <?= date('F Y') ?></h3>
                    <?php if (!$isCutoffLocked || $hasDispensasi): ?>
                        <a href="<?= base_url('/laporan-kinerja') ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus mr-1"></i> Input Laporan Baru
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Deskripsi Kegiatan</th>
                            <th>Status</th>
                            <th>Catatan Verifikator</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($laporanSaya)): ?>
                            <?php foreach ($laporanSaya as $i => $lap): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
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
                                        <?= esc($lap->catatan_verifikator ?? '-') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada laporan bulan ini. Mulai input kegiatan Anda!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!empty($laporanSaya)): ?>
                <div class="card-footer text-center bg-light">
                    <a href="<?= base_url('/laporan-kinerja') ?>" class="text-primary">
                        Lihat Semua Laporan Saya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Panel Informasi -->
    <div class="col-lg-4">
        <!-- Status Cut-Off Card -->
        <div class="card shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Informasi</h3>
            </div>
            <div class="card-body">
                <!-- Status Cut-Off Visual -->
                <div class="text-center mb-4">
                    <div class="mb-2">
                        <span class="text-muted">Batas Input Laporan</span>
                    </div>
                    <?php if ($isCutoffLocked && !$hasDispensasi): ?>
                        <div class="bg-danger rounded-lg p-3 text-white">
                            <i class="fas fa-lock fa-2x mb-2"></i>
                            <h5 class="mb-1">Form Terkunci</h5>
                            <small>Periode input sudah berakhir (tanggal <?= $cutoff ?>)</small>
                        </div>
                        <div class="mt-3">
                            <a href="<?= base_url('/dispensasi') ?>" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-paper-plane mr-1"></i> Ajukan Dispensasi
                            </a>
                        </div>
                    <?php elseif ($isCutoffLocked && $hasDispensasi): ?>
                        <div class="bg-warning rounded-lg p-3 text-dark">
                            <i class="fas fa-hourglass-half fa-2x mb-2"></i>
                            <h5 class="mb-1">Dispensasi Aktif</h5>
                            <small>Form input dibuka sementara hingga batas waktu dispensasi</small>
                        </div>
                    <?php else: ?>
                        <div class="bg-success rounded-lg p-3 text-white">
                            <i class="fas fa-lock-open fa-2x mb-2"></i>
                            <h5 class="mb-1">Form Terbuka</h5>
                            <small>Sisa <?= $cutoff - $today ?> hari lagi sebelum cut-off</small>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Petunjuk Singkat -->
                <div class="callout callout-info">
                    <h6><i class="fas fa-lightbulb mr-1"></i> Panduan</h6>
                    <ul class="pl-3 mb-0" style="font-size: 0.85rem;">
                        <li>Input laporan kegiatan harian Anda</li>
                        <li>Hari Sabtu & Minggu tidak dapat diinput</li>
                        <li>Tanggal di masa depan tidak diizinkan</li>
                        <li>Sertakan foto dokumentasi kegiatan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
