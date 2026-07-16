<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMONA - Sistem Informasi Monitoring Aduan</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
</head>

<body>

    <header class="navbar">
        <div class="container navbar-wrapper">
            <a href="<?= base_url('/') ?>" class="logo">
                <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
            </a>

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>" class="active">Beranda</a>
                <a href="<?= base_url('buat-aduan') ?>">Buat Aduan</a>
                <a href="<?= base_url('lacak-aduan') ?>">Lacak Aduan</a>
            </nav>

            <div class="nav-login">
                <a href="<?= base_url('login') ?>" class="btn-login">Login</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-content">
                <h1>Selamat Datang di <span>SIMONA</span></h1>
                <p>
                    Platform resmi pemantauan aspirasi dan pengaduan civitas akademika.
                    Wujudkan transparansi, akuntabilitas, dan kepercayaan di lingkungan kampus.
                </p>

                <div class="hero-actions">
                    <a href="<?= base_url('buat-aduan') ?>" class="btn btn-primary">Buat Aduan Sekarang</a>
                    <a href="<?= base_url('lacak-aduan') ?>" class="btn btn-outline">Lacak Status Aduan</a>
                </div>

                <div class="hero-preview">
                    <img src="<?= base_url('assets/img/dashboard-preview.png') ?>" alt="Preview Dashboard SIMONA"
                        class="dashboard-img">

                    <div class="floating-card">
                        <div class="floating-icon">✓</div>
                        <div>
                            <h4>Sistem Terintegrasi</h4>
                            <p>Data aduan diproses secara real-time oleh departemen terkait.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>10.000+</h3>
                        <p>Aduan Tersampaikan</p>
                    </div>

                    <div class="stat-card">
                        <h3>95%</h3>
                        <p>Tingkat Penyelesaian</p>
                    </div>

                    <div class="stat-card">
                        <h3>&lt; 24 Jam</h3>
                        <p>Respon Awal</p>
                    </div>

                    <div class="stat-card">
                        <h3>100%</h3>
                        <p>Transparan</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="features section">
            <div class="container">
                <div class="section-title">
                    <h2>Fitur Unggulan Kami</h2>
                    <p>Solusi lengkap untuk pengelolaan pengaduan kampus yang efisien.</p>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <h3>Buat Aduan</h3>
                        <p>Laporkan kendala, saran, atau keluhan Anda dengan formulir yang mudah dan cepat.</p>
                    </div>

                    <div class="feature-card">
                        <h3>Lacak Status</h3>
                        <p>Pantau perkembangan tindak lanjut aduan Anda secara real-time melalui sistem kami.</p>
                    </div>

                    <div class="feature-card">
                        <h3>Respon Cepat</h3>
                        <p>Sistem otomatis mendistribusikan aduan ke departemen terkait untuk penanganan segera.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="cara-kerja" class="how-it-works section">
            <div class="container">
                <div class="section-title">
                    <h2>Bagaimana SIMONA Bekerja?</h2>
                </div>

                <div class="steps">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h4>Buat Aduan</h4>
                        <p>Input keluhan melalui form</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h4>Dapatkan Tiket</h4>
                        <p>Mahasiswa menyimpan tiket</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h4>Verifikasi & Tanggapan</h4>
                        <p>Admin menanggapi aduan</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h4>Lacak Status Aduan</h4>
                        <p>Melacak aduan dengan tiket</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta">
            <div class="container">
                <div class="cta-box">
                    <h2>Siap Memberikan Aspirasi Anda?</h2>
                    <p>
                        Mari bersama membangun lingkungan kampus yang lebih baik.
                        Setiap suara Anda sangat berharga bagi kemajuan kita bersama.
                    </p>

                    <div class="cta-actions">
                        <a href="<?= base_url('buat-aduan') ?>" class="btn btn-light">Buat Aduan Baru</a>
                        <a href="#cara-kerja" class="btn btn-outline-light">Pelajari Prosedur</a>
                    </div>
                </div>
            </div>
        </section>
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