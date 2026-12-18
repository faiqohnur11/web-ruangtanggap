<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RuangTanggap | Beranda</title>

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
            <a href="beranda.php" class="active">Beranda</a>
            <a href="tentang.php">Tentang</a>
        </div>

        <a href="login.php" class="landing-login-btn">
            <i class="bi bi-box-arrow-in-right"></i>
            Masuk
        </a>
    </div>
</nav>

<!-- BERANDA -->
<section class="landing-hero" id="beranda">
    <div class="landing-hero-container">

        <div class="landing-hero-content">
            <div class="landing-label">
                <i class="bi bi-megaphone"></i>
                Layanan Pelaporan Fasilitas Kampus
            </div>

            <h1>RuangTanggap</h1>

            <h2>
                Solusi Laporan Kerusakan
                Fasilitas Kampus
            </h2>

            <p>
                Laporkan, pantau, dan ikuti proses penanganan
                kerusakan fasilitas kampus dengan mudah dan transparan.
            </p>

            <div class="landing-hero-actions">
                <a href="login.php" class="landing-primary-btn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a href="tentang.php" class="landing-secondary-btn">
                    Pelajari Lebih Lanjut
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="landing-hero-image">
            <img src="./assets/img/kampus.png" alt="Gedung kampus">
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