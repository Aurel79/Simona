<?php
$kodeAduan = $kodeAduan ?? 'ADU-20260525-0001';

$status = $status ?? 'diproses';
$prioritas = $prioritas ?? 'tinggi';

$statusClassMap = [
    'pending' => 'status-pending',
    'diproses' => 'status-process',
    'selesai' => 'status-done',
    'ditolak' => 'status-rejected',
];

$prioritasClassMap = [
    'rendah' => 'priority-low',
    'sedang' => 'priority-medium',
    'tinggi' => 'priority-high',
    'urgent' => 'priority-urgent',
];

$statusLabelMap = [
    'pending' => 'Pending',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'ditolak' => 'Ditolak',
];

$prioritasLabelMap = [
    'rendah' => 'Rendah',
    'sedang' => 'Sedang',
    'tinggi' => 'Tinggi',
    'urgent' => 'Urgent',
];

$statusClass = $statusClassMap[$status] ?? 'status-pending';
$prioritasClass = $prioritasClassMap[$prioritas] ?? 'priority-medium';

$statusLabel = $statusLabelMap[$status] ?? 'Pending';
$prioritasLabel = $prioritasLabelMap[$prioritas] ?? 'Sedang';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pelacakan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/konfirmasi-pelacakan.css') ?>">
</head>

<body>

    <header class="navbar">
        <div class="container navbar-wrapper">
            <a href="<?= base_url('/') ?>" class="logo">
                <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
            </a>

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('buat-aduan') ?>">Buat Aduan</a>
                <a href="<?= base_url('lacak-aduan') ?>" class="active">Lacak Aduan</a>
            </nav>

            <div class="nav-login">
                <a href="<?= base_url('login') ?>" class="btn-login">Login</a>
            </div>
        </div>
    </header>

    <main class="tracking-confirmation-page">
        <div class="container">
            <div class="tracking-wrapper">

                <section class="tracking-header">
                    <div class="tracking-icon-main">
                        <img src="<?= base_url('assets/icons/icon-search-file.svg') ?>" alt="Icon Lacak Aduan">
                    </div>

                    <h1>Lacak Status Aduan</h1>
                    <p>
                        Masukkan kode aduan Anda atau unggah file PDF tiket untuk memantau
                        proses penyelesaian secara real-time.
                    </p>
                </section>

                <!-- Form Lacak -->
                <section class="tracking-search-card">
                    <form action="<?= base_url('konfirmasi-pelacakan') ?>" method="get">
                        <div class="tracking-form-group">
                            <label for="kode_aduan">Kode Aduan</label>
                            <input type="text" id="kode_aduan" name="kode_aduan" class="tracking-input"
                                value="<?= esc($kodeAduan) ?>" placeholder="ADU-20260525-0001">
                        </div>

                        <div class="tracking-actions">
                            <button type="submit" class="tracking-btn tracking-btn-primary">
                                <img src="<?= base_url('assets/icons/icon-search-earth.svg') ?>" alt="Icon Lacak Aduan">
                                Lacak
                            </button>

                            <label for="upload_ticket" class="tracking-btn tracking-btn-outline">
                                <img src="<?= base_url('assets/icons/icon-pdf.svg') ?>" alt="Icon upload Aduan"> Upload
                                PDF Ticket
                            </label>

                            <input type="file" id="upload_ticket" name="upload_ticket" class="upload-input"
                                accept="application/pdf">
                        </div>
                    </form>
                </section>

                <section class="complaint-detail-card">
                    <div class="complaint-detail-header">
                        <h2 class="complaint-code"><?= esc($kodeAduan) ?></h2>
                       <span class="status-pill <?= esc($statusClass) ?>">
                            <?= esc($statusLabel) ?>
                        </span>
                        <span class="status-pill <?= esc($prioritasClass) ?>">
                            <?= esc($prioritasLabel) ?>
                        </span>
                    </div>

                    <div class="complaint-info-grid">
                        <div class="info-item">
                            <span>Nama Pelapor</span>
                            <strong>Budi Santoso</strong>
                        </div>

                        <div class="info-item">
                            <span>Tanggal Keluhan</span>
                            <strong>25 Mei 2026</strong>
                        </div>

                        <div class="info-item">
                            <span>Kategori Aduan</span>
                            <strong>Fasilitas Kampus</strong>
                        </div>

                        <div class="info-item">
                            <span>Email</span>
                            <strong>budi@telkomuniversity.ac.id</strong>
                        </div>

                        <div class="info-item">
                            <span>Nomor WhatsApp</span>
                            <strong>081234567890</strong>
                        </div>

                        <div class="info-item">
                            <span>NIM</span>
                            <strong>2201234567</strong>
                        </div>
                    </div>

                    <div class="complaint-message">
                        <label>Isi Aduan</label>

                        <div class="message-box">
                            <p>
                                Terjadi kerusakan pada proyektor di ruang kelas C.301 yang mengakibatkan
                                perkuliahan terhambat. Proyektor sering mati mendadak setelah digunakan
                                selama 15 menit. Mohon segera dilakukan pengecekan dan perbaikan demi
                                kelancaran kegiatan belajar mengajar. Terima kasih.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Riwayat -->
                <section class="history-section">
                    <h2 class="history-title">Riwayat & Tanggapan</h2>

                    <div class="timeline">

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>

                            <div class="timeline-card">
                                <div class="timeline-card-header">
                                    <h3>Aduan Dibuat</h3>
                                    <span class="timeline-date">25 Mei 2026, 09:15</span>
                                </div>

                                <p>
                                    Laporan telah berhasil dibuat oleh Pelapor dan masuk ke antrean sistem SIMONA.
                                </p>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>

                            <div class="timeline-card">
                                <div class="timeline-card-header">
                                    <h3>Aduan Diproses</h3>
                                    <span class="timeline-date">25 Mei 2026, 14:30</span>
                                </div>

                                <p>
                                    Admin telah memverifikasi laporan dan meneruskan ke Bagian Sarana & Prasarana.
                                </p>

                                <div class="admin-note">
                                    <strong>Catatan Admin:</strong>
                                    <p>
                                        "Terima kasih atas laporannya. Tim teknisi akan segera meluncur
                                        ke lokasi pada besok pagi pukul 08:00 WIB."
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item active">
                            <span class="timeline-dot"></span>

                            <div class="timeline-current">
                                <h3>Menunggu Tindakan Lanjutan</h3>
                                <p>Status saat ini: Tim teknisi sedang dalam perjalanan atau persiapan alat.</p>
                            </div>
                        </div>

                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a href="<?= base_url('/') ?>" class="logo-footer">
                    <img src="<?= base_url('assets/img/logo-simona-footer.png') ?>" alt="Logo SIMONA">
                </a>

                <p>
                    Sistem monitoring aduan terintegrasi untuk menciptakan transparansi
                    dan akuntabilitas di lingkungan akademik kampus.
                </p>
            </div>

            <div class="footer-links">
                <h4>Menu Cepat</h4>
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('buat-aduan') ?>">Buat Aduan</a>
                <a href="<?= base_url('lacak-aduan') ?>">Lacak Status Aduan</a>
                <a href="<?= base_url('login') ?>">Login Admin</a>
            </div>

            <div class="footer-contact">
                <h4>Hubungi Kami</h4>
                <ul>
                    <li>
                        <img src="<?= base_url('assets/icons/icon-location.svg') ?>" alt="Lokasi">
                        <span>Telkom University Surabaya</span>
                    </li>
                    <li>
                        <img src="<?= base_url('assets/icons/icon-email.svg') ?>" alt="Email">
                        <span>simona@telkomuniversity.ac.id</span>
                    </li>
                    <li>
                        <img src="<?= base_url('assets/icons/icon-phone.svg') ?>" alt="Telepon">
                        <span>(031) 123-4567</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 Prodi Sistem Informasi, Telkom University Surabaya. All Rights Reserved.</p>
        </div>
    </footer>

</body>

</html>