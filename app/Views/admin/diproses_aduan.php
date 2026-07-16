<?php
$row = [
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
];

$detailUrl = base_url('admin/detail-aduan/' . $row['kode']) . '?from=diproses';

function format_kode_aduan($kode)
{
    return str_replace('-', '-<br>', esc($kode));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diproses - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/admin-all-complaints.css') ?>">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div>
                <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-logo">
                    <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
                </a>

                <nav class="sidebar-menu">
                    <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-dashboard-black.svg') ?>" alt="" class="sidebar-icon">
                        <span>Dashboard</span>
                    </a>

                    <a href="<?= base_url('admin/semua-aduan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-list.svg') ?>" alt="" class="sidebar-icon">
                        <span>Semua Aduan</span>
                    </a>

                    <a href="<?= base_url('admin/pending') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-pending.svg') ?>" alt="" class="sidebar-icon">
                        <span>Pending</span>
                    </a>

                    <a href="<?= base_url('admin/diproses') ?>" class="sidebar-link active">
                        <img src="<?= base_url('assets/icons/icon-process-blue2.svg') ?>" alt="" class="sidebar-icon">
                        <span>Diproses</span>
                    </a>

                    <a href="<?= base_url('admin/selesai') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-done.svg') ?>" alt="" class="sidebar-icon">
                        <span>Selesai</span>
                    </a>

                    <a href="<?= base_url('admin/ditolak') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-rejected.svg') ?>" alt="" class="sidebar-icon">
                        <span>Ditolak</span>
                    </a>

                    <p class="sidebar-section-title">Analytics</p>

                    <a href="<?= base_url('admin/laporan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-report.svg') ?>" alt="" class="sidebar-icon">
                        <span>Laporan</span>
                    </a>

                    <a href="<?= base_url('admin/kategori') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-category.svg') ?>" alt="" class="sidebar-icon">
                        <span>Kategori</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <a href="<?= base_url('/') ?>" class="sidebar-link logout-link">
                    <img src="<?= base_url('assets/icons/icon-logout.svg') ?>" alt="" class="sidebar-icon">
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">

            <header class="topbar">
                <h1>Diproses</h1>

                <div class="admin-profile">
                    <div class="admin-profile-text">
                        <strong>Administrator</strong>
                        <span>super_admin</span>
                    </div>

                    <img src="<?= base_url('assets/img/admin-avatar.png') ?>" alt="Admin" class="admin-avatar">
                </div>
            </header>

            <section class="page-content">

                <div class="filter-card">
                    <div class="filter-title">
                        <img src="<?= base_url('assets/icons/icon-filter.svg') ?>" alt="">
                        <h2>Filter Pencarian</h2>
                    </div>

                    <form action="<?= base_url('admin/diproses') ?>" method="get" id="filterForm">
                        <div class="filter-grid">
                            <div class="filter-group">
                                <label for="date_from">Date From</label>
                                <input type="date" id="date_from" name="date_from">
                            </div>

                            <div class="filter-group">
                                <label for="date_to">Date To</label>
                                <input type="date" id="date_to" name="date_to">
                            </div>

                            <div class="filter-group">
                                <label for="category">Category</label>
                                <select id="category" name="category">
                                    <option value="">Semua Kategori</option>
                                    <option value="akademik">Akademik</option>
                                    <option value="fasilitas">Fasilitas</option>
                                    <option value="ti">TI</option>
                                    <option value="keamanan">Keamanan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    <option value="diproses" selected>Diproses</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="priority">Priority</label>
                                <select id="priority" name="priority">
                                    <option value="">Semua Prioritas</option>
                                    <option value="rendah">Rendah</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="tinggi">Tinggi</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-line"></div>

                        <div class="filter-actions">
                            <div class="filter-left-actions">
                                <button type="submit" class="btn btn-primary">
                                    Terapkan Filter
                                </button>

                                <button type="button" class="btn btn-muted" id="resetFilter">
                                    Reset Filter
                                </button>
                            </div>

                            <div class="filter-right-actions">
                                <button type="button" class="btn btn-excel" id="exportExcel">
                                    <img src="<?= base_url('assets/icons/icon-file-excel.svg') ?>" alt="">
                                    <span>Export Excel</span>
                                </button>

                                <button type="button" class="btn btn-pdf" id="exportPdf">
                                    <img src="<?= base_url('assets/icons/icon-file-pdf.svg') ?>" alt="">
                                    <span>Export PDF</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-card">
                    <div class="table-header">
                        <h2>Daftar Aduan Diproses</h2>
                        <span>1 Total</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="complaint-table" id="complaintTable">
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
                                <tr>
                                    <td>
                                        <a href="<?= $detailUrl ?>" class="code-link">
                                            <?= format_kode_aduan($row['kode']) ?>
                                        </a>
                                    </td>

                                    <td><?= $row['tanggal'] ?></td>

                                    <td>
                                        <div class="reporter">
                                            <strong><?= $row['nama'] ?></strong>
                                            <span><?= esc($row['nim']) ?></span>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge <?= esc($row['kategori_class']) ?>">
                                            <?= esc($row['kategori']) ?>
                                        </span>
                                    </td>

                                    <td class="root-cause">
                                        <?= esc($row['root_cause']) ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= esc($row['prioritas_class']) ?>">
                                            <?= esc($row['prioritas']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge <?= esc($row['status_class']) ?>">
                                            <?= esc($row['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="<?= $detailUrl ?>" class="action-eye">
                                            <img src="<?= base_url('assets/icons/icon-eye-blue.svg') ?>" alt="Lihat Detail">
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-area">
                        <p>Showing 1 of 1</p>

                        <div class="pagination">
                            <button type="button" class="page-btn">‹</button>
                            <button type="button" class="page-number active">1</button>
                            <button type="button" class="page-btn">›</button>
                        </div>
                    </div>
                </div>

            </section>

        </main>

    </div>

    <script>
        const resetFilter = document.getElementById('resetFilter');
        const filterForm = document.getElementById('filterForm');
        const exportExcel = document.getElementById('exportExcel');
        const exportPdf = document.getElementById('exportPdf');

        resetFilter.addEventListener('click', function () {
            filterForm.reset();
            window.location.href = "<?= base_url('admin/diproses') ?>";
        });

        exportExcel.addEventListener('click', function () {
            const table = document.getElementById('complaintTable');
            let csv = [];

            for (let row of table.rows) {
                let rowData = [];

                for (let cell of row.cells) {
                    rowData.push('"' + cell.innerText.replace(/\n/g, ' ').trim() + '"');
                }

                csv.push(rowData.join(','));
            }

            const csvFile = new Blob([csv.join('\n')], {
                type: 'text/csv;charset=utf-8;'
            });

            const downloadLink = document.createElement('a');
            downloadLink.download = 'laporan-aduan-diproses.csv';
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.click();
        });

        exportPdf.addEventListener('click', function () {
            window.print();
        });
    </script>

</body>

</html>