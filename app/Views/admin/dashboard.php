<?php
$aduanRows = [
    [
        'kode' => 'ADU-20260525-0001',
        'tanggal' => '25 Mei<br>2026',
        'nama' => 'Budi<br>Santoso',
        'nim' => '123456789',
        'kategori' => 'Akademik',
        'kategori_class' => 'badge-blue',
        'root_cause' => 'Keterlambatan input nilai',
        'prioritas' => 'Urgent',
        'prioritas_class' => 'badge-red',
        'status' => 'Diproses',
        'status_class' => 'badge-yellow',
    ],
    [
        'kode' => 'ADU-20260525-0002',
        'tanggal' => '25 Mei<br>2026',
        'nama' => 'Siti<br>Aminah',
        'nim' => '987654321',
        'kategori' => 'Fasilitas',
        'kategori_class' => 'badge-green',
        'root_cause' => 'AC di ruang L.402 tidak dingin',
        'prioritas' => 'Sedang',
        'prioritas_class' => 'badge-orange',
        'status' => 'Pending',
        'status_class' => 'badge-blue',
    ],
    [
        'kode' => 'ADU-20260524-0342',
        'tanggal' => '24 Mei<br>2026',
        'nama' => 'Andi<br>Wijaya',
        'nim' => '44556778',
        'kategori' => 'TI',
        'kategori_class' => 'badge-purple',
        'root_cause' => 'Gagal akses SIAKAD saat pengisian data',
        'prioritas' => 'Urgent',
        'prioritas_class' => 'badge-red',
        'status' => 'Selesai',
        'status_class' => 'badge-green',
    ],
];

function detail_url_dashboard($kode)
{
    return base_url('admin/detail-aduan/' . $kode) . '?from=dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/admin-dashboard.css') ?>">
</head>

<body>

    <div class="dashboard-layout">

        <aside class="sidebar">
            <div>
                <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-logo">
                    <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
                </a>

                <nav class="sidebar-menu">
                    <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-link active">
                        <img src="<?= base_url('assets/icons/icon-dashboard.svg') ?>" class="sidebar-icon" alt="">
                        <span>Dashboard</span>
                    </a>

                    <a href="<?= base_url('admin/semua-aduan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-list.svg') ?>" class="sidebar-icon" alt="">
                        <span>Semua Aduan</span>
                    </a>

                    <a href="<?= base_url('admin/pending') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-pending.svg') ?>" class="sidebar-icon" alt="">
                        <span>Pending</span>
                    </a>

                    <a href="<?= base_url('admin/diproses') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-process.svg') ?>" class="sidebar-icon" alt="">
                        <span>Diproses</span>
                    </a>

                    <a href="<?= base_url('admin/selesai') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-done.svg') ?>" class="sidebar-icon" alt="">
                        <span>Selesai</span>
                    </a>

                    <a href="<?= base_url('admin/ditolak') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-rejected.svg') ?>" class="sidebar-icon" alt="">
                        <span>Ditolak</span>
                    </a>

                    <p class="sidebar-section-title">Analytics</p>

                    <a href="<?= base_url('admin/laporan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-report.svg') ?>" class="sidebar-icon" alt="">
                        <span>Laporan</span>
                    </a>

                    <a href="<?= base_url('admin/kategori') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-category.svg') ?>" class="sidebar-icon" alt="">
                        <span>Kategori</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <a href="<?= base_url('/') ?>" class="sidebar-link logout-link">
                    <img src="<?= base_url('assets/icons/icon-logout.svg') ?>" class="sidebar-icon" alt="">
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">

            <header class="topbar">
                <h1>Dashboard</h1>

                <div class="admin-profile">
                    <div class="admin-profile-text">
                        <strong>Administrator</strong>
                        <span>super_admin</span>
                    </div>

                    <img src="<?= base_url('assets/img/admin-avatar.png') ?>" alt="Admin" class="admin-avatar">
                </div>
            </header>

            <section class="dashboard-content">

                <div class="dashboard-header">
                    <div class="dashboard-title">
                        <h2>Overview Aduan</h2>
                        <p>Pantau status pengaduan mahasiswa secara real-time.</p>
                    </div>

                    <div class="dashboard-actions">
                        <a href="<?= base_url('admin/laporan') ?>" class="btn btn-outline">
                            <img src="<?= base_url('assets/icons/icon-download-report.svg') ?>" alt="" class="btn-icon">
                            <span>Export Laporan</span>
                        </a>

                        <a href="<?= base_url('admin/kategori') ?>" class="btn btn-primary">
                            <img src="<?= base_url('assets/icons/icon-plus.svg') ?>" alt="" class="btn-icon">
                            <span>Tambah Kategori</span>
                        </a>
                    </div>
                </div>

                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="summary-top">
                            <span class="summary-label">Pending</span>
                            <img src="<?= base_url('assets/icons/icon-hourglass.svg') ?>" class="summary-icon" alt="">
                        </div>
                        <div class="summary-number">5</div>
                        <p class="summary-desc">Aduan baru</p>
                        <div class="summary-progress"><span style="width: 24%;"></span></div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-top">
                            <span class="summary-label">Diproses</span>
                            <img src="<?= base_url('assets/icons/icon-process-blue.svg') ?>" class="summary-icon" alt="">
                        </div>
                        <div class="summary-number">1</div>
                        <p class="summary-desc">Sedang ditinjau</p>
                        <div class="summary-progress"><span style="width: 12%;"></span></div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-top">
                            <span class="summary-label">Selesai</span>
                            <img src="<?= base_url('assets/icons/icon-check-green.svg') ?>" class="summary-icon" alt="">
                        </div>
                        <div class="summary-number">3</div>
                        <p class="summary-desc">Telah diatasi</p>
                        <div class="summary-progress"><span style="width: 34%;"></span></div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-top">
                            <span class="summary-label">Ditolak</span>
                            <img src="<?= base_url('assets/icons/icon-close.svg') ?>" class="summary-icon" alt="">
                        </div>
                        <div class="summary-number">0</div>
                        <p class="summary-desc">Tidak valid</p>
                        <div class="summary-progress"><span style="width: 0%;"></span></div>
                    </div>
                </div>

                <div class="dashboard-middle">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Statistik Aduan per Kategori</h3>

                            <div class="chart-legend">
                                <span class="legend-item"><i class="legend-dot dot-selesai"></i>Selesai</span>
                                <span class="legend-item"><i class="legend-dot dot-diproses"></i>Diproses</span>
                                <span class="legend-item"><i class="legend-dot dot-pending"></i>Pending</span>
                            </div>
                        </div>

                        <div class="chart-area">
                            <?php
                            $barHeights = ['170px', '240px', '110px', '170px', '170px', '94px'];
                            foreach ($barHeights as $height):
                            ?>
                                <div class="bar-group">
                                    <div class="bar-stack" style="height: <?= $height ?>;">
                                        <div class="bar-part bar-pending" style="height: 34%;"></div>
                                        <div class="bar-part bar-diproses" style="height: 34%;"></div>
                                        <div class="bar-part bar-selesai" style="height: 32%;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="chart-labels">
                            <span>Akademik</span>
                            <span>TI</span>
                            <span>Keamanan</span>
                            <span>Fasilitas</span>
                            <span>Pelayanan</span>
                            <span>Lainnya</span>
                        </div>
                    </div>

                    <div class="manage-card">
                        <h3>Kelola Aduan</h3>

                        <div class="manage-list">
                            <a href="<?= base_url('admin/semua-aduan?priority=urgent') ?>" class="manage-item">
                                <div class="manage-icon">
                                    <img src="<?= base_url('assets/icons/icon-priority.svg') ?>" alt="">
                                </div>
                                <div class="manage-text">
                                    <strong>Prioritaskan Antrian</strong>
                                    <span>Uraikan aduan darurat sekarang</span>
                                </div>
                            </a>

                            <a href="<?= base_url('admin/selesai') ?>" class="manage-item">
                                <div class="manage-icon">
                                    <img src="<?= base_url('assets/icons/icon-archive.svg') ?>" alt="">
                                </div>
                                <div class="manage-text">
                                    <strong>Arsip Aduan Selesai</strong>
                                    <span>Pindahkan data lama ke arsip</span>
                                </div>
                            </a>

                            <a href="<?= base_url('admin/kategori') ?>" class="manage-item">
                                <div class="manage-icon">
                                    <img src="<?= base_url('assets/icons/icon-setting.svg') ?>" alt="">
                                </div>
                                <div class="manage-text">
                                    <strong>Kelola Kategori</strong>
                                    <span>Edit struktur pengelompokan</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-header">
                        <h3>Daftar Aduan</h3>
                        <span class="total-badge">145 Total</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="complaint-table">
                            <thead>
                                <tr>
                                    <th>Kode Aduan</th>
                                    <th>Tanggal</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Root Cause</th>
                                    <th>Prioritas</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($aduanRows as $row): ?>
                                    <tr>
                                        <td>
                                            <a href="<?= detail_url_dashboard($row['kode']) ?>" class="code-link">
                                                <?= str_replace('-', '-<br>', esc($row['kode'])) ?>
                                            </a>
                                        </td>

                                        <td><?= $row['tanggal'] ?></td>

                                        <td>
                                            <div class="reporter">
                                                <strong><?= $row['nama'] ?></strong>
                                                <span><?= esc($row['nim']) ?></span>
                                            </div>
                                        </td>

                                        <td><span class="badge <?= esc($row['kategori_class']) ?>"><?= esc($row['kategori']) ?></span></td>
                                        <td class="root-cause"><?= esc($row['root_cause']) ?></td>
                                        <td><span class="badge <?= esc($row['prioritas_class']) ?>"><?= esc($row['prioritas']) ?></span></td>
                                        <td><span class="badge <?= esc($row['status_class']) ?>"><?= esc($row['status']) ?></span></td>

                                        <td>
                                            <a href="<?= detail_url_dashboard($row['kode']) ?>" class="action-eye">
                                                <img src="<?= base_url('assets/icons/icon-eye-blue.svg') ?>" alt="Lihat Detail">
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-area">
                        <p class="pagination-info">Showing 1–10 of 145</p>

                        <div class="pagination">
                            <button class="page-btn">‹</button>
                            <button class="page-number active">1</button>
                            <button class="page-number">2</button>
                            <button class="page-number">3</button>
                            <span>...</span>
                            <button class="page-number">15</button>
                            <button class="page-btn">›</button>
                        </div>
                    </div>
                </div>

            </section>

        </main>

    </div>

</body>

</html>