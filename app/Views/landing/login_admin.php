<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/login-admin.css') ?>">
</head>

<body>

    <main class="login-page">
        <section class="login-left">
            <div class="login-left-content">
                <h1>Sistem Informasi Monitoring Aduan</h1>

                <p>
                    Platform manajemen aduan terpadu yang dirancang untuk memastikan
                    setiap aspirasi civitas akademika dikelola dengan transparansi tinggi,
                    akuntabilitas penuh, dan penyelesaian yang sistematis.
                </p>

                <div class="login-features">
                    <div class="login-feature-card">
                        <img src="<?= base_url('assets/icons/icon-management.svg') ?>" alt="Icon Manajemen Aduan">
                        <span>Manajemen Aduan</span>
                    </div>

                    <div class="login-feature-card">
                        <img src="<?= base_url('assets/icons/icon-monitoring.svg') ?>" alt="Icon Monitoring Real-Time">
                        <span>Monitoring Real-Time</span>
                    </div>

                    <div class="login-feature-card">
                        <img src="<?= base_url('assets/icons/icon-security.svg') ?>" alt="Icon Keamanan Data">
                        <span>Keamanan Data</span>
                    </div>
                </div>
            </div>

            <div class="login-left-bottom">
                <div class="login-line"></div>

                <div class="login-stats">
                    <div class="login-stat">
                        <strong>10.000+</strong>
                        <span>Aduan Masuk</span>
                    </div>

                    <div class="login-stat">
                        <strong>95%</strong>
                        <span>Tingkat Penyelesaian</span>
                    </div>

                    <div class="login-stat">
                        <strong>&lt;24 Jam</strong>
                        <span>Respon Awal</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="login-right">
            <div class="login-right-inner">
                <div class="login-card">
                    <div class="login-admin-icon">
                        <img src="<?= base_url('assets/icons/icon-shield-login.svg') ?>" alt="Icon Login Admin">
                    </div>

                    <h2>Login<br>Administrator</h2>

                    <p class="login-subtitle">
                        Akses dashboard pengelolaan aduan SIMONA
                    </p>

                    <form action="<?= base_url('dashboard-admin') ?>" method="get" id="loginForm">
                        <div class="login-form-group">
                            <label for="username">Username</label>

                            <div class="login-input-wrapper">
                                <img src="<?= base_url('assets/icons/icon-user-login.svg') ?>" alt="Icon Username"
                                    class="login-input-icon">

                                <input type="text" id="username" name="username" class="login-input"
                                    placeholder="Masukkan username anda" autocomplete="username">
                            </div>

                            <p id="usernameError" class="login-error">
                                Username wajib diisi.
                            </p>
                        </div>

                        <div class="login-form-group">
                            <label for="password">Password</label>

                            <div class="login-input-wrapper">
                                <img src="<?= base_url('assets/icons/icon-lock-login.svg') ?>" alt="Icon Password"
                                    class="login-input-icon">

                                <input type="password" id="password" name="password" class="login-input"
                                    placeholder="Masukkan password anda" autocomplete="current-password">

                                <button type="button" class="password-toggle" id="passwordToggle">
                                    <img src="<?= base_url('assets/icons/icon-eye-login.svg') ?>"
                                        alt="Tampilkan Password">
                                </button>
                            </div>

                            <p id="passwordError" class="login-error">
                                Password wajib diisi.
                            </p>
                        </div>

                        <button type="submit" class="login-submit">
                            <span class="login-submit-text">Masuk</span>
                        </button>
                    </form>

                    <div class="login-info">
                        <img src="<?= base_url('assets/icons/icon-info-login.svg') ?>" alt="Icon Informasi">

                        <p>
                            Akses hanya diperuntukkan bagi administrator yang berwenang.
                            Semua aktivitas login dipantau dan dicatat dalam sistem keamanan.
                        </p>
                    </div>
                </div>

                <a href="<?= base_url('/') ?>" class="back-home">
                    ← Kembali ke Beranda
                </a>
            </div>
        </section>

    </main>

    <script>
        const loginForm = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');
        const passwordToggle = document.getElementById('passwordToggle');

        loginForm.addEventListener('submit', function (event) {
            let isValid = true;

            if (usernameInput.value.trim() === '') {
                usernameInput.classList.add('is-invalid');
                usernameError.classList.add('show');
                isValid = false;
            } else {
                usernameInput.classList.remove('is-invalid');
                usernameError.classList.remove('show');
            }

            if (passwordInput.value.trim() === '') {
                passwordInput.classList.add('is-invalid');
                passwordError.classList.add('show');
                isValid = false;
            } else {
                passwordInput.classList.remove('is-invalid');
                passwordError.classList.remove('show');
            }

            if (!isValid) {
                event.preventDefault();
            }
        });

        usernameInput.addEventListener('input', function () {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                usernameError.classList.remove('show');
            }
        });

        passwordInput.addEventListener('input', function () {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                passwordError.classList.remove('show');
            }
        });

        passwordToggle.addEventListener('click', function () {
            const currentType = passwordInput.getAttribute('type');

            if (currentType === 'password') {
                passwordInput.setAttribute('type', 'text');
            } else {
                passwordInput.setAttribute('type', 'password');
            }
        });
    </script>

</body>

</html>