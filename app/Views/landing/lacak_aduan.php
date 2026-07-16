<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Aduan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/lacak-aduan.css') ?>">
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

    <main class="track-page">
        <div class="container">
            <div class="track-wrapper">

                <section class="track-header">
                    <div class="track-icon-main">
                        <img src="<?= base_url('assets/icons/icon-search-file.svg') ?>" alt="Icon Lacak Aduan">
                    </div>

                    <h1>Lacak Status Aduan</h1>
                    <p>
                        Masukkan kode aduan Anda atau unggah file PDF tiket untuk memantau
                        proses penyelesaian secara real-time.
                    </p>
                </section>

                <section class="track-card">
                    <form action="<?= base_url('konfirmasi-pelacakan') ?>" method="get" id="trackForm">
                        <div class="track-form-group">
                            <label for="kode_aduan">Kode Aduan</label>

                            <input
                                type="text"
                                id="kode_aduan"
                                name="kode_aduan"
                                class="track-input"
                                placeholder="ADU-20260525-0001"
                                autocomplete="off"
                                required
                            >

                            <p id="kodeError" class="track-error">
                                Masukkan kode aduan terlebih dahulu.
                            </p>
                        </div>

                        <div class="track-actions">
                            <button type="submit" class="track-btn track-btn-primary">
                                <img src="<?= base_url('assets/icons/icon-search-earth.svg') ?>" alt="Icon Lacak Aduan">
                                Lacak
                            </button>

                            <label for="upload_ticket" class="track-btn track-btn-outline">
                                <img src="<?= base_url('assets/icons/icon-pdf.svg') ?>" alt="Icon Upload Aduan">
                                Upload PDF Ticket
                            </label>

                            <input
                                type="file"
                                id="upload_ticket"
                                name="upload_ticket"
                                class="upload-input"
                                accept="application/pdf"
                            >
                        </div>
                    </form>
                </section>

                <section class="empty-state" id="emptyState">
                    <div class="empty-state-content">
                        <img
                            src="<?= base_url('assets/icons/icon-empty-folder.svg') ?>"
                            alt="Belum Ada Hasil Pencarian"
                            class="empty-state-icon"
                        >

                        <h2>Belum Ada Hasil Pencarian</h2>
                        <p>
                            Gunakan kolom pencarian di atas untuk memasukkan kode aduan
                            dan melihat detail status perkembangan laporan Anda secara real-time.
                        </p>
                    </div>
                </section>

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
        const trackForm = document.getElementById('trackForm');
        const kodeAduanInput = document.getElementById('kode_aduan');
        const kodeError = document.getElementById('kodeError');
        const uploadTicket = document.getElementById('upload_ticket');

        trackForm.addEventListener('submit', function (event) {
            const kodeAduan = kodeAduanInput.value.trim();

            if (kodeAduan === '') {
                event.preventDefault();

                kodeAduanInput.classList.add('is-invalid');
                kodeError.classList.add('show');
                kodeAduanInput.focus();

                return;
            }

            kodeAduanInput.classList.remove('is-invalid');
            kodeError.classList.remove('show');
        });

        kodeAduanInput.addEventListener('input', function () {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                kodeError.classList.remove('show');
            }
        });

        if (uploadTicket) {
            uploadTicket.addEventListener('change', function () {
                if (this.files.length > 0) {
                    alert('File PDF ticket berhasil dipilih: ' + this.files[0].name);
                }
            });
        }
    </script>

</body>

</html>