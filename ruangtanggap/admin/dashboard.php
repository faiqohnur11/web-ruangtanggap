<?php
require_once '../config.php';
$db = new Database();

// Mengambil data statistik
$total = $db->sql("SELECT COUNT(*) AS jumlah FROM reports");

$menunggu = $db->countWhere("reports", [
    'status' => 'Menunggu'
]);

$diproses = $db->countWhere("reports", [
    'status' => 'Diproses'
]);

$selesai = $db->countWhere("reports", [
    'status' => 'Selesai'
]);

$totalLaporan = $total[0]['jumlah'] ?? 0;

$namaAdmin = htmlspecialchars(
    $_SESSION['nama'] ?? 'Administrator',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!-- JUDUL HALAMAN -->
<div class="mb-4">

    <h3 class="student-page-title mb-1">
        <i class="bi bi-grid-1x2-fill me-2"></i>
        Dashboard Admin
    </h3>

    <p class="admin-page-description mb-0">
        Ringkasan pengelolaan laporan fasilitas kampus.
    </p>

</div>


<!-- WELCOME CARD -->
<div class="card student-card student-create-card mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h4 class="fw-bold mb-2">
                    <i class="bi bi-person-check me-2"></i>
                    Selamat Datang, <?= $namaAdmin; ?>!
                </h4>

                <p class="mb-0">
                    Kelola laporan kerusakan dan feedback fasilitas
                    kampus melalui RuangTanggap.
                </p>

            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">

                <i class="bi bi-building-gear"
                   style="font-size: 65px; opacity: 0.75;"></i>

            </div>

        </div>

    </div>

</div>


<!-- STATISTIK -->
<div class="row g-3 mb-4">

    <!-- TOTAL LAPORAN -->
    <div class="col-lg-3 col-md-6">

        <div class="small-box student-stat stat-total">

            <div class="inner">
                <h3><?= (int)$totalLaporan; ?></h3>
                <p>Total Laporan</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <a href="index.php?page=laporan" class="small-box-footer">
                Lihat laporan
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>


    <!-- MENUNGGU -->
    <div class="col-lg-3 col-md-6">

        <div class="small-box student-stat stat-waiting">

            <div class="inner">
                <h3><?= (int)$menunggu; ?></h3>
                <p>Menunggu</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <a href="index.php?page=laporan" class="small-box-footer">
                Lihat laporan
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>


    <!-- DIPROSES -->
    <div class="col-lg-3 col-md-6">

        <div class="small-box student-stat stat-process">

            <div class="inner">
                <h3><?= (int)$diproses; ?></h3>
                <p>Sedang Diproses</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <a href="index.php?page=laporan" class="small-box-footer">
                Lihat laporan
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>


    <!-- SELESAI -->
    <div class="col-lg-3 col-md-6">

        <div class="small-box student-stat stat-done">

            <div class="inner">
                <h3><?= (int)$selesai; ?></h3>
                <p>Selesai</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-check-circle"></i>
            </div>

            <a href="index.php?page=laporan" class="small-box-footer">
                Lihat laporan
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>

</div>


<!-- INFORMASI RUANGTANGGAP -->
<div class="card student-card">

    <div class="card-header">

        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-info-circle me-2"></i>
            Informasi RuangTanggap
        </h5>

    </div>

    <div class="card-body">

        <p>
            RuangTanggap merupakan sistem informasi untuk membantu
            mahasiswa melaporkan kerusakan fasilitas kampus serta
            memantau proses penanganannya.
        </p>

        <a href="index.php?page=laporan" class="btn btn-primary">
            <i class="bi bi-clipboard-check me-1"></i>
            Lihat Data Laporan
        </a>

    </div>

</div>
