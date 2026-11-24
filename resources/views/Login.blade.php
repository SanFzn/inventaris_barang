<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101b35">
    <title>Masuk | Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="login-page">
    @if(session('success'))
        <div class="logout-toast alert alert-success d-flex align-items-center gap-2 shadow" role="status">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <main class="auth-shell">
        <div class="auth-layout">
            <section class="company-panel" aria-labelledby="company-title">
                <div class="company-photo" role="img" aria-label="Suasana kantor profesional" aria-hidden="true"></div>
                <div class="company-overlay" aria-hidden="true"></div>

                <a class="company-brand" href="{{ url('/') }}" aria-label="PT Cakrawala Global Yaksa">
                    <img src="{{ asset('images/LOGO.png') }}" alt="PT Cakrawala Global Yaksa" class="company-logo">
                    <span class="company-tagline">IT FOR BUSSINESS</span>
                </a>

                <div class="company-copy">
                    <span class="company-eyebrow"><span></span> MENGENAL PERUSAHAAN</span>
                    <h1 id="company-title">Teknologi untuk<br><span>masa depan bisnis.</span></h1>
                    <p class="company-intro">Membangun solusi digital yang membantu bisnis melangkah lebih jauh.</p>
                </div>

                <div class="company-information">
                    <article class="company-info">
                        <span class="company-info-number">01</span>
                        <div>
                            <h2>Profil</h2>
                            <p>PT Cakrawala Global Yaksa adalah perusahaan yang bergerak dibidang IT untuk memberikan produk-produk IT berkualitas handal, tidak kalah dengan produk IT internasional.</p>
                        </div>
                    </article>
                    <article class="company-info">
                        <span class="company-info-number">02</span>
                        <div>
                            <h2>Visi</h2>
                            <p>PT Cakrawala Global Yaksa adalah menjadi salah satu software developer diatas standar internasional yang memberikan solusi-solusi efektif dan efesien dengan teknologi kekinian.</p>
                        </div>
                    </article>
                    <article class="company-info">
                        <span class="company-info-number">03</span>
                        <div>
                            <h2>Misi</h2>
                            <p>PT Cakrawala Global Yaksa adalah komitmen atas tercapainya kepuasan konsumen dengan mengoptimalkan keuntungan konsumen yang sebaik-baiknya.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="login-panel" aria-labelledby="login-title">
                <div class="login-panel-glow" aria-hidden="true"></div>
                <div class="login-content">
                    <div class="login-heading">
                        <span class="login-kicker"><span></span> AREA PENGGUNA</span>
                        <h2 id="login-title">Selamat datang</h2>
                        <p>Masuk untuk melanjutkan ke sistem inventaris Anda.</p>
                    </div>

                    @if($errors->any())
                        <div class="login-error" role="alert">
                            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/login') }}" class="login-form">
                        @csrf
                        <div class="form-field">
                            <label for="username">Username</label>
                            <div class="input-shell">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                <input
                                    id="username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Masukkan username"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="password">Password</label>
                            <div class="input-shell password-shell">
                                <i class="bi bi-lock" aria-hidden="true"></i>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="togglePassword"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-eye" id="toggleIcon" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="login-submit">
                            <span>Masuk ke akun</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>

                    <div class="login-security">
                        <i class="bi bi-shield-lock" aria-hidden="true"></i>
                        <span>Akses aman dan hanya untuk pengguna terdaftar</span>
                    </div>
                </div>

                <footer class="login-footer">
                    <span>© {{ date('Y') }} Inventaris Barang</span>
                    <span><i class="bi bi-lock-fill" aria-hidden="true"></i> Secure sign in</span>
                </footer>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePasswordButton = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput && togglePasswordButton) {
                togglePasswordButton.addEventListener('click', () => {
                    const isPasswordVisible = passwordInput.type === 'text';
                    passwordInput.type = isPasswordVisible ? 'password' : 'text';
                    togglePasswordButton.setAttribute('aria-pressed', String(!isPasswordVisible));
                    togglePasswordButton.setAttribute(
                        'aria-label',
                        isPasswordVisible ? 'Tampilkan password' : 'Sembunyikan password'
                    );
                    if (toggleIcon) {
                        toggleIcon.className = isPasswordVisible ? 'bi bi-eye' : 'bi bi-eye-slash';
                    }
                });
            }

            const logoutToast = document.querySelector('.logout-toast');
            if (logoutToast) {
                setTimeout(() => {
                    logoutToast.classList.remove('show');
                    setTimeout(() => {
                        if (logoutToast.parentNode) {
                            logoutToast.parentNode.removeChild(logoutToast);
                        }
                    }, 300);
                }, 3500);
            }
        });
    </script>
</body>
</html>
