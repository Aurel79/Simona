<?php
$kodeAduan = $kodeAduan ?? 'ADU-20260525-0002';
$fromPage = service('request')->getGet('from') ?? 'semua-aduan';

$dummyAduan = [
    'ADU-20260525-0001' => [
        'kode' => 'ADU-20260525-0001',
        'nama' => 'Budi Santoso',
        'nim' => '123456789',
        'email' => 'budi@telkomuniversity.ac.id',
        'whatsapp' => '081111222333',
        'kategori' => 'Akademik',
        'tanggal_keluhan' => '25 Mei 2026',
        'diterima' => '25 Mei 2026, 13:20 WIB',
        'status' => 'Diproses',
        'prioritas' => 'Urgent',
        'isi' => 'Saya ingin melaporkan adanya keterlambatan input nilai pada salah satu mata kuliah. Nilai belum muncul di sistem akademik sehingga menghambat proses pengecekan hasil studi mahasiswa.',
        'root_cause' => 'Keterlambatan input nilai',
        'tindak_lanjut' => 'Menghubungi bagian akademik untuk melakukan verifikasi data nilai.',
        'riwayat_nama' => 'Tim Akademik',
        'riwayat_pesan' => 'Sedang melakukan pengecekan data nilai pada sistem akademik.',
        'riwayat_jam' => '14:00',
    ],

    'ADU-20260525-0002' => [
        'kode' => 'ADU-20260525-0002',
        'nama' => 'Siti Aminah',
        'nim' => '987654321',
        'email' => 'siti@telkomuniversity.ac.id',
        'whatsapp' => '081234567890',
        'kategori' => 'Fasilitas Kampus',
        'tanggal_keluhan' => '25 Mei 2026',
        'diterima' => '25 Mei 2026, 14:30 WIB',
        'status' => 'Pending',
        'prioritas' => 'Sedang',
        'isi' => 'Saya ingin melaporkan bahwa AC di Ruang Kelas 402 Gedung C sedang tidak berfungsi dengan baik sejak pagi tadi. Ruangan menjadi sangat panas dan mengganggu konsentrasi mahasiswa saat perkuliahan berlangsung. Mohon segera dilakukan pengecekan dan perbaikan unit.',
        'root_cause' => '',
        'tindak_lanjut' => '',
        'riwayat_nama' => 'Tim Fasilitas',
        'riwayat_pesan' => 'Sedang konfirmasi logistik untuk penggantian freon.',
        'riwayat_jam' => '15:00',
    ],

    'ADU-20260524-0342' => [
        'kode' => 'ADU-20260524-0342',
        'nama' => 'Andi Wijaya',
        'nim' => '44556778',
        'email' => 'andi@telkomuniversity.ac.id',
        'whatsapp' => '082222333444',
        'kategori' => 'TI',
        'tanggal_keluhan' => '24 Mei 2026',
        'diterima' => '24 Mei 2026, 09:10 WIB',
        'status' => 'Selesai',
        'prioritas' => 'Urgent',
        'isi' => 'Saya mengalami kendala saat mengakses SIAKAD. Sistem tidak dapat dibuka ketika saya mencoba melakukan pengisian data akademik.',
        'root_cause' => 'Gangguan akses sistem SIAKAD',
        'tindak_lanjut' => 'Tim TI telah melakukan pengecekan dan pemulihan akses sistem.',
        'riwayat_nama' => 'Tim TI',
        'riwayat_pesan' => 'Akses SIAKAD telah berhasil dipulihkan.',
        'riwayat_jam' => '10:30',
    ],

    'ADU-20260527-0123' => [
        'kode' => 'ADU-20260527-0123',
        'nama' => 'Maria Katarin',
        'nim' => '23022011',
        'email' => 'maria@telkomuniversity.ac.id',
        'whatsapp' => '082302201123',
        'kategori' => 'Lainnya',
        'tanggal_keluhan' => '27 Mei 2026',
        'diterima' => '27 Mei 2026, 13:10 WIB',
        'status' => 'Ditolak',
        'prioritas' => 'Rendah',
        'isi' => 'Tidak mempunyai teman kelompok mata kuliah Basis Data.',
        'root_cause' => 'Tidak punya teman kelompok',
        'tindak_lanjut' => 'Dosen Pengampu sudah membantu mencarikan.',
        'riwayat_nama' => 'Lainnya',
        'riwayat_pesan' => 'Sudah Dicarikan',
        'riwayat_jam' => '14:30',
    ],
];

$aduan = $dummyAduan[$kodeAduan] ?? $dummyAduan['ADU-20260525-0002'];

$backUrl = base_url('admin/semua-aduan');
$activeMenu = 'semua-aduan';
$activeIcon = 'icon-list-blue.svg';

if ($fromPage === 'dashboard') {
    $backUrl = base_url('dashboard-admin');
    $activeMenu = 'dashboard';
} elseif ($fromPage === 'pending') {
    $backUrl = base_url('admin/pending');
    $activeMenu = 'pending';
} elseif ($fromPage === 'diproses') {
    $backUrl = base_url('admin/diproses');
    $activeMenu = 'diproses';
} elseif ($fromPage === 'selesai') {
    $backUrl = base_url('admin/selesai');
    $activeMenu = 'selesai';
} elseif ($fromPage === 'ditolak') {
    $backUrl = base_url('admin/ditolak');
    $activeMenu = 'ditolak';
}

$statusClassMap = [
    'Pending' => 'status-pending',
    'Diproses' => 'status-process',
    'Selesai' => 'status-done',
    'Ditolak' => 'status-rejected',
];

$priorityClassMap = [
    'Rendah' => 'priority-low',
    'Sedang' => 'priority-medium',
    'Tinggi' => 'priority-high',
    'Urgent' => 'priority-urgent',
];

$statusClass = $statusClassMap[$aduan['status']] ?? 'status-pending';
$priorityClass = $priorityClassMap[$aduan['prioritas']] ?? 'priority-medium';

function is_active_menu($activeMenu, $menuName)
{
    return $activeMenu === $menuName ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aduan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/admin-detail-complaint.css') ?>">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div>
                <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-logo">
                    <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
                </a>

                <nav class="sidebar-menu">
                    <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'dashboard') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'dashboard' ? 'icon-dashboard.svg' : 'icon-dashboard-black.svg')) ?>" alt="" class="sidebar-icon">
                        <span>Dashboard</span>
                    </a>

                    <a href="<?= base_url('admin/semua-aduan') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'semua-aduan') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'semua-aduan' ? 'icon-list-blue.svg' : 'icon-list.svg')) ?>" alt="" class="sidebar-icon">
                        <span>Semua Aduan</span>
                    </a>

                    <a href="<?= base_url('admin/pending') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'pending') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'pending' ? 'icon-pending-blue.svg' : 'icon-pending.svg')) ?>" alt="" class="sidebar-icon">
                        <span>Pending</span>
                    </a>

                    <a href="<?= base_url('admin/diproses') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'diproses') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'diproses' ? 'icon-process-blue2.svg' : 'icon-process.svg')) ?>" alt="" class="sidebar-icon">
                        <span>Diproses</span>
                    </a>

                    <a href="<?= base_url('admin/selesai') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'selesai') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'selesai' ? 'icon-done-blue.svg' : 'icon-done.svg')) ?>" alt="" class="sidebar-icon">
                        <span>Selesai</span>
                    </a>

                    <a href="<?= base_url('admin/ditolak') ?>" class="sidebar-link <?= is_active_menu($activeMenu, 'ditolak') ?>">
                        <img src="<?= base_url('assets/icons/' . ($activeMenu === 'ditolak' ? 'icon-rejected-blue.svg' : 'icon-rejected.svg')) ?>" alt="" class="sidebar-icon">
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
                <div class="topbar-left">
                    <a href="<?= $backUrl ?>" class="back-link">
                        <img src="<?= base_url('assets/icons/icon-arrow-left.svg') ?>" alt="" class="back-icon">
                    </a>

                    <div class="topbar-divider"></div>

                    <h1>Detail Aduan</h1>
                </div>

                <div class="admin-profile">
                    <div class="admin-profile-text">
                        <strong>Administrator</strong>
                        <span>super_admin</span>
                    </div>

                    <img src="<?= base_url('assets/img/admin-avatar.png') ?>" alt="Admin" class="admin-avatar">
                </div>
            </header>

            <section class="detail-content">

                <div class="detail-card complaint-title-card">
                    <div class="complaint-title-row">
                        <h2><?= esc($aduan['kode']) ?></h2>

                        <span class="status-badge <?= esc($statusClass) ?>">
                            <?= esc($aduan['status']) ?>
                        </span>

                        <span class="priority-badge <?= esc($priorityClass) ?>">
                            <?= esc($aduan['prioritas']) ?>
                        </span>
                    </div>

                    <p class="received-date">
                        <img src="<?= base_url('assets/icons/icon-calendar.svg') ?>" alt="" class="inline-icon">
                        <span>Diterima pada <?= esc($aduan['diterima']) ?></span>
                    </p>
                </div>

                <div class="detail-card">
                    <h3>Informasi Pelapor</h3>

                    <div class="info-grid">
                        <div class="info-item">
                            <span>Nama Pelapor</span>
                            <strong><?= esc($aduan['nama']) ?></strong>
                        </div>

                        <div class="info-item">
                            <span>NIM</span>
                            <strong><?= esc($aduan['nim']) ?></strong>
                        </div>

                        <div class="info-item">
                            <span>Email</span>
                            <strong><?= esc($aduan['email']) ?></strong>
                        </div>

                        <div class="info-item">
                            <span>WhatsApp</span>
                            <strong><?= esc($aduan['whatsapp']) ?></strong>
                        </div>

                        <div class="info-item">
                            <span>Kategori</span>
                            <strong><?= esc($aduan['kategori']) ?></strong>
                        </div>

                        <div class="info-item">
                            <span>Tanggal Keluhan</span>
                            <strong><?= esc($aduan['tanggal_keluhan']) ?></strong>
                        </div>
                    </div>
                </div>

                <div class="detail-card">
                    <h3>Isi Aduan</h3>

                    <div class="complaint-message">
                        "<?= esc($aduan['isi']) ?>"
                    </div>
                </div>

                <div class="two-column-grid">
                    <div class="detail-card">
                        <h3>Root Cause</h3>
                        <textarea class="form-textarea" placeholder="Tentukan penyebab masalah..."><?= esc($aduan['root_cause']) ?></textarea>
                    </div>

                    <div class="detail-card">
                        <h3>Tindak Lanjut</h3>
                        <textarea class="form-textarea" placeholder="Langkah penanganan yang diambil..."><?= esc($aduan['tindak_lanjut']) ?></textarea>
                    </div>
                </div>

                <div class="two-column-grid small-grid">
                    <div class="detail-card action-card">
                        <h3>
                            <img src="<?= base_url('assets/icons/icon-flag-blue.svg') ?>" alt="" class="section-icon">
                            <span>Update Prioritas</span>
                        </h3>

                        <select class="form-select">
                            <option <?= $aduan['prioritas'] === 'Rendah' ? 'selected' : '' ?>>Rendah</option>
                            <option <?= $aduan['prioritas'] === 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                            <option <?= $aduan['prioritas'] === 'Tinggi' ? 'selected' : '' ?>>Tinggi</option>
                            <option <?= $aduan['prioritas'] === 'Urgent' ? 'selected' : '' ?>>Urgent</option>
                        </select>
                    </div>

                    <div class="detail-card action-card">
                        <h3>
                            <img src="<?= base_url('assets/icons/icon-status-blue.svg') ?>" alt="" class="section-icon">
                            <span>Update Status</span>
                        </h3>

                        <select class="form-select">
                            <option <?= $aduan['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option <?= $aduan['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option <?= $aduan['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option <?= $aduan['status'] === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                </div>

                <div class="detail-card history-card">
                    <h3>Riwayat Tanggapan</h3>

                    <div class="timeline">
                        <div class="timeline-item active">
                            <div class="timeline-dot"></div>

                            <div class="timeline-content">
                                <div>
                                    <strong><?= esc($aduan['riwayat_nama']) ?></strong>
                                    <p><?= esc($aduan['riwayat_pesan']) ?></p>
                                </div>

                                <span><?= esc($aduan['riwayat_jam']) ?></span>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <div class="timeline-dot"></div>

                            <div class="timeline-content">
                                <div>
                                    <strong>Sistem</strong>
                                    <p><em>Status saat ini: <?= esc($aduan['status']) ?></em></p>
                                </div>

                                <span>14:35</span>
                            </div>
                        </div>
                    </div>

                    <div class="response-form">
                        <label for="response">Tambah Tanggapan</label>

                        <textarea id="response" class="response-textarea" placeholder="Tulis pesan ke pelapor..."></textarea>

                        <div class="response-bottom">
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Catatan Internal</span>
                            </label>

                            <button type="button" class="send-button">
                                <img src="<?= base_url('assets/icons/icon-send-white.svg') ?>" alt="" class="send-icon">
                                <span>Kirim</span>
                            </button>
                        </div>
                    </div>
                </div>

            </section>

        </main>

    </div>

</body>

</html>