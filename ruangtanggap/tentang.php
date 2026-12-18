<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RuangTanggap | Tentang</title>

    <link rel="stylesheet" href="./assets/css/ruangtanggap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="landing-page">

<!-- NAVBAR -->
<nav class="landing-navbar">
    <div class="landing-nav-container">
        <a href="beranda.php" class="landing-brand">
            <i class="bi bi-buildings"></i>
            <span>RuangTanggap</span>
        </a>

        <div class="landing-nav-menu">
            <a href="beranda.php">Beranda</a>
            <a href="tentang.php" class="active">Tentang</a>
        </div>

        <a href="index.php" class="landing-login-btn">
            <i class="bi bi-box-arrow-in-right"></i>
            Masuk
        </a>
    </div>
</nav>

<!-- TENTANG RUANGTANGGAP -->
<section class="landing-features" id="tentang">

    <div class="landing-section-heading">
        <span></span>
        <h3>Tentang RuangTanggap</h3>
        <span></span>
    </div>

    <p style="text-align:center; max-width:850px; margin:0 auto 35px; color:var(--text-muted); font-size:14px; line-height:1.8;">
        RuangTanggap merupakan sistem informasi berbasis web yang
        digunakan untuk melaporkan kerusakan fasilitas kampus.
        Melalui sistem ini, mahasiswa dapat menyampaikan laporan,
        memantau proses penanganan, serta memberikan feedback
        terhadap hasil penanganan laporan.
    </p>

    <!-- FITUR UTAMA -->
    <div class="landing-section-heading">
        <span></span>
        <h3>Fitur Utama RuangTanggap</h3>
        <span></span>
    </div>

    <div class="landing-feature-grid">

        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <i class="bi bi-file-earmark-plus"></i>
            </div>
            <div>
                <h4>Buat Laporan</h4>
                <p>Sampaikan laporan kerusakan fasilitas kampus.</p>
            </div>
        </div>

        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div>
                <h4>Pantau Proses</h4>
                <p>Lihat perkembangan laporan secara berkala.</p>
            </div>
        </div>

        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <i class="bi bi-chat-dots"></i>
            </div>
            <div>
                <h4>Berikan Feedback</h4>
                <p>Beri penilaian setelah laporan selesai.</p>
            </div>
        </div>

        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <h4>Transparan</h4>
                <p>Informasi penanganan laporan lebih terbuka.</p>
            </div>
        </div>

    </div>
</section>

<!-- BANTUAN / CARA PENGGUNAAN -->
<section class="landing-workflow" id="bantuan">

    <div class="landing-section-heading">
        <span></span>
        <h3>Bagaimana Cara Menggunakan RuangTanggap?</h3>
        <span></span>
    </div>

    <div class="landing-workflow-grid">

        <div class="landing-step">
            <div class="landing-step-icon">
                <i class="bi bi-person"></i>
            </div>
            <h5>1. Masuk atau<br>daftar akun</h5>
        </div>

        <div class="landing-step">
            <div class="landing-step-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <h5>2. Buat laporan<br>kerusakan</h5>
        </div>

        <div class="landing-step">
            <div class="landing-step-icon">
                <i class="bi bi-gear"></i>
            </div>
            <h5>3. Tim terkait<br>memproses laporan</h5>
        </div>

        <div class="landing-step">
            <div class="landing-step-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <h5>4. Pantau status<br>hingga selesai</h5>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="landing-footer">
    <p>
        © 2026 RuangTanggap
        <span>•</span>
        Bersama menjaga fasilitas kampus
    </p>
</footer>

</body>
</html>