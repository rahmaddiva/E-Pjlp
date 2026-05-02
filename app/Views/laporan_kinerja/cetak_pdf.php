<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Kinerja - <?= esc($user->nama_lengkap) ?> - <?= $namaBulan ?> <?= $tahun ?></title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        .header-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 12px;
        }

        .info-table td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 11px;
        }

        .info-label {
            font-weight: bold;
            width: 120px;
        }

        .info-sep {
            width: 10px;
            text-align: center;
        }

        table.laporan {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table.laporan th,
        table.laporan td {
            border: 1px solid #333;
            padding: 6px 8px;
            vertical-align: top;
        }

        table.laporan th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
            text-transform: uppercase;
        }

        table.laporan td {
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #999;
            padding: 20px;
        }

        .foto-dukung {
            max-width: 150px;
            max-height: 100px;
            display: block;
            margin: 2px auto;
        }

        .paraf-img {
            max-width: 60px;
            max-height: 40px;
            display: block;
            margin: 0 auto;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
        }

        .badge-disetujui {
            background-color: #28a745;
        }

        .badge-menunggu {
            background-color: #ffc107;
            color: #333;
        }

        .badge-ditolak {
            background-color: #dc3545;
        }

        .footer-section {
            margin-top: 30px;
            width: 100%;
        }

        .footer-section td {
            vertical-align: top;
            padding: 5px;
        }

        .ttd-area {
            text-align: center;
            padding-top: 10px;
        }

        .ttd-line {
            margin-top: 60px;
            border-bottom: 1px solid #333;
            width: 180px;
            display: inline-block;
        }

        .page-info {
            text-align: center;
            font-size: 9px;
            color: #999;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <!-- Judul -->
    <div class="header-title">URAIAN TUGAS</div>

    <!-- Info Pegawai -->
    <table class="info-table">
        <tr>
            <td class="info-label">NAMA</td>
            <td class="info-sep">:</td>
            <td><?= esc($user->nama_lengkap) ?></td>
        </tr>
        <tr>
            <td class="info-label">TEMPAT KERJA</td>
            <td class="info-sep">:</td>
            <td>DP3AP2KB</td>
        </tr>
        <tr>
            <td class="info-label">BULAN</td>
            <td class="info-sep">:</td>
            <td><?= $namaBulan ?> <?= $tahun ?></td>
        </tr>
    </table>

    <!-- Tabel Laporan -->
    <table class="laporan">
        <thead>
            <tr>
                <th style="width: 30px;">NO</th>
                <th style="width: 100px;">HARI/TANGGAL<br>/BULAN/TAHUN</th>
                <th style="width: 170px;">KEGIATAN HARIAN</th>
                <th style="width: 180px;">DATA DUKUNG</th>
                <th style="width: 70px;">PARAF</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="5" class="no-data">Tidak ada data laporan untuk bulan <?= $namaBulan ?> <?= $tahun ?>.</td>
                </tr>
            <?php else: ?>
                <?php
                $no = 1;
                // Group laporan by tanggal
                $grouped = [];
                foreach ($laporan as $row) {
                    $grouped[$row->tanggal][] = $row;
                }

                foreach ($grouped as $tanggal => $items):
                    $hariIndex = (int) date('w', strtotime($tanggal));
                    $namaHari = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'][$hariIndex];
                    $tglFormatted = date('d-m-Y', strtotime($tanggal));
                    $rowCount = count($items);
                ?>
                    <?php foreach ($items as $idx => $row): ?>
                        <tr>
                            <?php if ($idx === 0): ?>
                                <td class="text-center" <?= $rowCount > 1 ? 'rowspan="' . $rowCount . '"' : '' ?>>
                                    <?= $no ?>
                                </td>
                                <td <?= $rowCount > 1 ? 'rowspan="' . $rowCount . '"' : '' ?>>
                                    <?= $namaHari ?>, <?= $tglFormatted ?>
                                </td>
                            <?php endif; ?>
                            <td>
                                <?= ($idx + 1) . '. ' . esc($row->deskripsi_kegiatan) ?>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($row->foto_dukung)): ?>
                                    <?php
                                    $fotoPath = FCPATH . 'uploads/laporan/' . $row->foto_dukung;
                                    if (file_exists($fotoPath)):
                                        $fotoData = base64_encode(file_get_contents($fotoPath));
                                        $fotoMime = mime_content_type($fotoPath);
                                    ?>
                                        <img src="data:<?= $fotoMime ?>;base64,<?= $fotoData ?>" class="foto-dukung" alt="Data Dukung">
                                    <?php else: ?>
                                        <span style="color:#999; font-style:italic; font-size:9px;">File tidak ditemukan</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color:#999;">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row->status_paraf === 'disetujui'): ?>
                                    <?php
                                    $ttdPath = FCPATH . 'ttd/ttd.JPG';
                                    if (file_exists($ttdPath)):
                                        $ttdData = base64_encode(file_get_contents($ttdPath));
                                        $ttdMime = mime_content_type($ttdPath);
                                    ?>
                                        <img src="data:<?= $ttdMime ?>;base64,<?= $ttdData ?>" class="paraf-img" alt="Paraf">
                                    <?php else: ?>
                                        <span class="status-badge badge-disetujui">✓</span>
                                    <?php endif; ?>
                                <?php elseif ($row->status_paraf === 'ditolak'): ?>
                                    <span class="status-badge badge-ditolak">✗</span>
                                <?php else: ?>
                                    <span class="status-badge badge-menunggu">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php
                    $no++;
                endforeach;
                ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer: Tanda Tangan -->
    <table class="footer-section">
        <tr>
            <td width="50%">&nbsp;</td>
            <td width="50%">
                <div class="ttd-area">
                    <p>Tanah Laut, <?= date('d') ?> <?= $namaBulan ?> <?= $tahun ?></p>
                    <p style="margin-bottom: 5px;">Kasubag Umum dan Kepegawaian,</p>
                    <?php
                    // Tampilkan tanda tangan digital jika ada laporan yang disetujui
                    $adaDisetujui = false;
                    if (!empty($laporan)) {
                        foreach ($laporan as $cek) {
                            if ($cek->status_paraf === 'disetujui') {
                                $adaDisetujui = true;
                                break;
                            }
                        }
                    }
                    $ttdFooterPath = FCPATH . 'ttd/ttd.JPG';
                    if ($adaDisetujui && file_exists($ttdFooterPath)):
                        $ttdFooterData = base64_encode(file_get_contents($ttdFooterPath));
                        $ttdFooterMime = mime_content_type($ttdFooterPath);
                    ?>
                        <img src="data:<?= $ttdFooterMime ?>;base64,<?= $ttdFooterData ?>" style="max-width: 120px; max-height: 80px; margin: 10px auto; display: block;" alt="Tanda Tangan">
                    <?php else: ?>
                        <div class="ttd-line"></div>
                    <?php endif; ?>
                    <p style="margin-top: 5px;"><strong>
                            IRMA RAHMAWATI, SE, M.Si<br>
                            NIP. 1997607042008032001
                        </strong></p>
                </div>
            </td>
        </tr>
    </table>

    <div class="page-info">
        Dicetak pada: <?= date('d/m/Y H:i') ?> WITA — e-Kinerja PJLP | Dinas P3AP2KB Kab. Tanah Laut
    </div>
</body>

</html>