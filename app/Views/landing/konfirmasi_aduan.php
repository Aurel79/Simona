<?php
$kodeAduan = $kodeAduan ?? 'ADU-20260525-0001';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Aduan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/konfirmasi-aduan.css') ?>">
</head>

<body>

    <header class="navbar">
        <div class="container navbar-wrapper">
            <a href="<?= base_url('/') ?>" class="logo">
                <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
            </a>

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('buat-aduan') ?>" class="active">Buat Aduan</a>
                <a href="<?= base_url('lacak-aduan') ?>">Lacak Aduan</a>
            </nav>

            <div class="nav-login">
                <a href="<?= base_url('login') ?>" class="btn-login">Login</a>
            </div>
        </div>
    </header>

    <main class="confirmation-page">
        <div class="container">
            <div class="confirmation-wrapper">

                <!-- Header -->
                <section class="confirmation-header">
                    <div class="confirmation-icon-main">
                        <img src="<?= base_url('assets/icons/icon-ceklis-hijau.svg') ?>" alt="Icon Konfirmasi Aduan">
                    </div>

                    <h1>Aduan Berhasil Dikirim!</h1>
                    <p>
                        Terima kasih telah berkontribusi untuk perbaikan layanan kami.
                        Laporan Anda telah kami terima dan akan segera diproses oleh tim administrasi.
                    </p>
                </section>

                <section class="ticket-card" id="ticketArea">
                    <p class="ticket-label">Kode Aduan Anda</p>

                    <h2 class="ticket-code" id="ticketCode">
                        <?= esc($kodeAduan) ?>
                    </h2>

                    <div class="ticket-actions">
                        <button type="button" class="ticket-btn primary" onclick="copyTicketCode()">
                            <img src="<?= base_url('assets/icons/icon-copy.svg') ?>" alt="Icon Copy Ticket"> Copy Kode Aduan
                        </button>

                        <button type="button" class="ticket-btn outline" onclick="downloadPdf()">
                            <img src="<?= base_url('assets/icons/icon-download.svg') ?>" alt="Icon Download Pdf"> Download PDF
                        </button>
                    </div>

                    <p class="ticket-note">
                        Simpan kode aduan Anda untuk melacak status laporan.
                    </p>

                    <p id="copyAlert" class="copy-alert">
                        Kode aduan berhasil disalin.
                    </p>
                </section>

                <!-- Info -->
                <section class="confirmation-info">
                    <img src="<?= base_url('assets/icons/icon-info.svg') ?>" alt="Icon Informasi">

                    <ul>
                        <li>Gunakan kode untuk tracking status</li>
                        <li>Simpan ticket dengan aman</li>
                        <li>Notifikasi akan dikirim melalui email/WhatsApp</li>
                        <li>Admin akan memproses laporan secepat mungkin</li>
                    </ul>
                </section>

                <!-- Bottom Button -->
                <div class="confirmation-bottom-actions">
                    <a href="<?= base_url('lacak-aduan') ?>" class="btn-track">
                        Lacak Status
                    </a>

                    <a href="<?= base_url('/') ?>" class="btn-home">
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </main>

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

    <script>
        function copyTicketCode() {
            const ticketCode = document.getElementById('ticketCode').innerText.trim();
            const copyAlert = document.getElementById('copyAlert');

            navigator.clipboard.writeText(ticketCode).then(function () {
                copyAlert.classList.add('show');

                setTimeout(function () {
                    copyAlert.classList.remove('show');
                }, 2000);
            });
        }

        function downloadPdf() {
            window.print();
        }
    </script>

</body>

</html>