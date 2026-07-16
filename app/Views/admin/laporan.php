<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Laporan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/admin-report.css') ?>">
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

                    <a href="<?= base_url('admin/diproses') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-process.svg') ?>" alt="" class="sidebar-icon">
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

                    <a href="<?= base_url('admin/laporan') ?>" class="sidebar-link active">
                        <img src="<?= base_url('assets/icons/icon-report-blue.svg') ?>" alt="" class="sidebar-icon">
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
                <h1>Manajemen Laporan</h1>

                <div class="admin-profile">
                    <div class="admin-profile-text">
                        <strong>Administrator</strong>
                        <span>super_admin</span>
                    </div>

                    <img src="<?= base_url('assets/img/admin-avatar.png') ?>" alt="Admin" class="admin-avatar">
                </div>
            </header>

            <section class="report-content" id="reportContent">

                <div class="filter-card">
                    <div class="filter-title">
                        <img src="<?= base_url('assets/icons/icon-filter.svg') ?>" alt="">
                        <h2>Filter Pencarian</h2>
                    </div>

                    <form action="<?= base_url('admin/laporan') ?>" method="get" id="filterForm">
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
                                    <option value="ti">TI</option>
                                    <option value="keamanan">Keamanan</option>
                                    <option value="fasilitas">Fasilitas</option>
                                    <option value="pelayanan">Pelayanan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="ditolak">Ditolak</option>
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

                <div class="summary-grid">
                    <div class="summary-card">
                        <div>
                            <p>TOTAL<br>ADUAN</p>
                            <strong>145</strong>
                        </div>

                        <div class="summary-icon blue-soft">
                            <img src="<?= base_url('assets/icons/icon-clipboard-blue.svg') ?>" alt="">
                        </div>
                    </div>

                    <div class="summary-card">
                        <div>
                            <p>DIPROSES</p>
                            <strong>45</strong>
                        </div>

                        <div class="summary-icon purple-soft">
                            <img src="<?= base_url('assets/icons/icon-process-blue.svg') ?>" alt="">
                        </div>
                    </div>

                    <div class="summary-card">
                        <div>
                            <p>SELESAI</p>
                            <strong>82</strong>
                        </div>

                        <div class="summary-icon cyan-soft">
                            <img src="<?= base_url('assets/icons/icon-check-circle.svg') ?>" alt="">
                        </div>
                    </div>

                    <div class="summary-card">
                        <div>
                            <p>URGENT</p>
                            <strong class="danger-text">18</strong>
                        </div>

                        <div class="summary-icon red-soft">
                            <img src="<?= base_url('assets/icons/icon-alert-red.svg') ?>" alt="">
                        </div>
                    </div>
                </div>

                <div class="report-grid">
                    <div class="chart-card">
                        <h2>Distribusi Status Aduan</h2>

                        <div class="donut-wrapper">
                            <div class="donut-chart">
                                <div class="donut-center">
                                    <strong>72%</strong>
                                    <span>SELESAI</span>
                                </div>
                            </div>
                        </div>

                        <div class="donut-legend">
                            <span>
                                <i class="dot dot-blue"></i>
                                Selesai
                            </span>

                            <span>
                                <i class="dot dot-gray"></i>
                                Pending
                            </span>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h2>Aduan per Kategori</h2>

                        <div class="category-chart">
                            <div class="category-bar-group">
                                <div class="category-bar" style="height: 130px;"></div>
                                <span>Akademik</span>
                            </div>

                            <div class="category-bar-group">
                                <div class="category-bar" style="height: 170px;"></div>
                                <span>TI</span>
                            </div>

                            <div class="category-bar-group">
                                <div class="category-bar" style="height: 88px;"></div>
                                <span>Keamanan</span>
                            </div>

                            <div class="category-bar-group">
                                <div class="category-bar" style="height: 145px;"></div>
                                <span>Fasilitas</span>
                            </div>

                            <div class="category-bar-group">
                                <div class="category-bar" style="height: 105px;"></div>
                                <span>Pelayanan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="trend-card">
                    <div class="trend-header">
                        <h2>Trend Aduan (30 Hari Terakhir)</h2>
                        <span>Update: 12 Jan 2024, 09:00</span>
                    </div>

                    <div class="trend-chart">
                        <svg viewBox="0 0 900 260" preserveAspectRatio="none">
                            <path
                                d="M0 205 C100 185, 135 170, 190 145 C260 120, 370 130, 430 138 C520 150, 500 215, 570 190 C650 160, 680 55, 735 30 C780 6, 850 20, 900 130"
                                fill="none"
                                stroke="#0057d9"
                                stroke-width="4"
                                stroke-linecap="round" />
                        </svg>

                        <div class="trend-labels">
                            <span>H-30</span>
                            <span>H-15</span>
                            <span>HARI INI</span>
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
            window.location.href = "<?= base_url('admin/laporan') ?>";
        });

        exportExcel.addEventListener('click', function () {
            const rows = [
                ['Jenis Laporan', 'Jumlah'],
                ['Total Aduan', '145'],
                ['Diproses', '45'],
                ['Selesai', '82'],
                ['Urgent', '18'],
                ['Akademik', '35'],
                ['TI', '42'],
                ['Keamanan', '20'],
                ['Fasilitas', '30'],
                ['Pelayanan', '18']
            ];

            const csv = rows.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');

            const csvFile = new Blob([csv], {
                type: 'text/csv;charset=utf-8;'
            });

            const downloadLink = document.createElement('a');
            downloadLink.download = 'laporan-manajemen-aduan.csv';
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.click();
        });

        exportPdf.addEventListener('click', function () {
            window.print();
        });
    </script>

</body>

</html>