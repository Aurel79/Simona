<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Aduan - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/buat-aduan.css') ?>">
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

    <main class="complaint-page">
        <div class="container">

            <section class="complaint-header">
                <div class="complaint-icon-main">
                    <img src="<?= base_url('assets/icons/icon-file.svg') ?>" alt="Icon Buat Aduan">
                </div>

                <h1>Buat Aduan</h1>
                <p>
                    Laporkan keluhan atau aspirasi Anda secara aman.
                    Kami menjamin kerahasiaan identitas setiap pelapor dalam sistem SIMONA.
                </p>
            </section>

            <section class="info-box">
                <img src="<?= base_url('assets/icons/icon-info.svg') ?>" alt="Icon Informasi" class="info-icon">

                <div>
                    <h3>Informasi Penting</h3>
                    <ul>
                        <li>Verifikasi aduan diproses dalam 3-5 hari kerja.</li>
                        <li>Anda akan menerima nomor tiket unik untuk pelacakan status.</li>
                        <li>Identitas pelapor dijamin anonim dan terlindungi secara sistem.</li>
                    </ul>
                </div>
            </section>

            <section class="complaint-card">
                <form action="<?= base_url('konfirmasi-aduan') ?>" method="get">
                <!-- <form action="<?= base_url('buat-aduan/simpan') ?>" method="post"> -->kalau backend sudah ada

                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-title">
                                <img src="<?= base_url('assets/icons/icon-user.svg') ?>" alt="Icon Data Pelapor">
                                <h2>Data Pelapor</h2>
                            </div>

                            <div class="secure-badge">
                                <span>✓</span>
                                Anonim Terjamin
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                    placeholder="Contoh: John Doe">
                            </div>

                            <div class="form-group">
                                <label for="nim">NIM</label>
                                <input type="text" id="nim" name="nim" class="form-control"
                                    placeholder="Contoh: 2021081012">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="email@university.ac.id">
                            </div>

                            <div class="form-group">
                                <label for="nomor_whatsapp">Nomor WhatsApp</label>
                                <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" class="form-control"
                                    placeholder="Contoh: 081234567890">

                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-title">
                                <img src="<?= base_url('assets/icons/icon-clipboard.svg') ?>" alt="Icon Detail Aduan">
                                <h2>Detail Aduan</h2>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="tanggal_kejadian">Tanggal Kejadian</label>
                                <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="kategori_aduan">Kategori Aduan</label>
                                <select id="kategori_aduan" name="kategori_aduan" class="form-control">
                                    <option value="">Pilih Kategori</option>
                                    <option value="akademik">Akademik</option>
                                    <option value="fasilitas">Fasilitas</option>
                                    <option value="layanan">Layanan Kampus</option>
                                    <option value="keamanan">Keamanan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="form-group full">
                                <label for="isi_aduan">Isi Aduan</label>
                                <textarea id="isi_aduan" name="isi_aduan" class="form-control"
                                    placeholder="Ceritakan detail kejadian secara kronologis..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Form -->
                    <div class="form-footer">
                        <div class="privacy-note">
                            <img src="<?= base_url('assets/icons/icon-shield.svg') ?>" alt="Icon Privasi">
                            <p>
                                Data Anda dienkripsi dan diproses sesuai kebijakan privasi program studi.
                            </p>
                        </div>

                        <button type="submit" class="btn-submit">Kirim Aduan</button>
                    </div>

                </form>
            </section>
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

</body>

</html>