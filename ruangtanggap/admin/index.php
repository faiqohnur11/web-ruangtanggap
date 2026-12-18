<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("location: ../");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

// Daftar halaman yang diizinkan
$halamanDiizinkan = [
    'dashboard',
    'laporan',
    'feedback',
    'kategori',
    'pengguna'
];

if (!in_array($page, $halamanDiizinkan, true)) {
    $page = 'dashboard';
}

$namaAdmin = htmlspecialchars(
    $_SESSION['nama'] ?? 'Administrator',
    ENT_QUOTES,
    'UTF-8'
);

// Menentukan menu aktif
function menuAktif($menu, $page) {
    return $menu === $page ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RuangTanggap | Admin</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <!-- CSS RuangTanggap -->
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini student-dashboard admin-dashboard">
<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-white border-bottom">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item d-flex align-items-center me-3">
                    <span class="admin-navbar-user">
    					<i class="bi bi-person-circle me-1"></i>
    						<?= $namaAdmin; ?>
					</span>
                </li>
            </ul>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <i class="bi bi-building-gear me-2"></i>
                <span class="brand-text fw-bold">RuangTanggap</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a href="index.php"
                           class="nav-link <?= menuAktif('dashboard', $page); ?>">

                            <i class="nav-icon bi bi-grid-1x2-fill"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <!-- DATA LAPORAN -->
                    <li class="nav-item">
                        <a href="index.php?page=laporan"
                           class="nav-link <?= menuAktif('laporan', $page); ?>">

                            <i class="nav-icon bi bi-clipboard-data"></i>
                            <p>Data Laporan</p>
                        </a>
                    </li>

                    <!-- FEEDBACK -->
                    <li class="nav-item">
                        <a href="index.php?page=feedback"
                           class="nav-link <?= menuAktif('feedback', $page); ?>">

                            <i class="nav-icon bi bi-chat-square-text"></i>
                            <p>Feedback Mahasiswa</p>
                        </a>
                    </li>

                    <!-- KATEGORI -->
                    <li class="nav-item">
                        <a href="index.php?page=kategori"
                           class="nav-link <?= menuAktif('kategori', $page); ?>">

                            <i class="nav-icon bi bi-tags"></i>
                            <p>Kategori Fasilitas</p>
                        </a>
                    </li>

                    <!-- PENGGUNA -->
                    <li class="nav-item">
                        <a href="index.php?page=pengguna"
                           class="nav-link <?= menuAktif('pengguna', $page); ?>">

                            <i class="nav-icon bi bi-people"></i>
                            <p>Manajemen Pengguna</p>
                        </a>
                    </li>

                    <!-- LOGOUT -->
                    <li class="nav-item mt-3">
                        <a href="../logout.php"
                           class="nav-link"
                           onclick="return confirm('Apakah kamu yakin ingin keluar?')">

                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid py-4">

                <?php require_once 'route.php'; ?>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="app-footer student-footer">
        <div class="float-end d-none d-sm-inline">
            RuangTanggap
        </div>

        <strong>
            Copyright &copy; 2026 RuangTanggap.
        </strong>

        Seluruh hak cipta dilindungi.

    </footer>
</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
