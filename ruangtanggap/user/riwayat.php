<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$idUser = $_SESSION['id_user'];

// ==========================================
// MENGAMBIL DATA RIWAYAT LAPORAN
// ==========================================

// Mengambil seluruh laporan milik user
$dataLaporan = $db->sql("
    SELECT * FROM reports
    WHERE id_user = ?
    ORDER BY id_report DESC
", [$idUser]);

// Mengambil seluruh data kategori
$dataKategori = $db->sql("
    SELECT * FROM categories
");

// Menyimpan kategori berdasarkan ID
$daftarKategori = [];

foreach ($dataKategori as $kategori) {
    $daftarKategori[$kategori['id_category']] = $kategori;
}

// Menghubungkan data laporan dengan kategori
foreach ($dataLaporan as &$laporan) {
    $idKategori = $laporan['id_category'];

    $laporan['nama_category'] =
        $daftarKategori[$idKategori]['nama_category'] ?? '-';
}
unset($laporan);

// Fungsi keamanan output
function amanRiwayat($data) {
    return htmlspecialchars((string)($data ?? ''), ENT_QUOTES, 'UTF-8');
}

// Fungsi warna status
function statusRiwayat($status) {
    switch ($status) {
        case 'Menunggu':
            return 'status-menunggu';

        case 'Diproses':
            return 'status-diproses';

        case 'Selesai':
            return 'status-selesai';

        case 'Ditolak':
            return 'status-ditolak';

        default:
            return 'status-default';
    }
}

// Fungsi warna prioritas
function prioritasRiwayat($prioritas) {
    switch ($prioritas) {
        case 'Rendah':
            return 'priority-low';

        case 'Sedang':
            return 'priority-medium';

        case 'Tinggi':
            return 'priority-high';

        default:
            return 'priority-default';
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Laporan | RuangTanggap</title>

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS RuangTanggap -->
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini student-history-page">
<div class="app-wrapper">

    <!-- ==================================
         NAVBAR
    =================================== -->
    <nav class="app-header navbar navbar-expand bg-white border-bottom">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item d-flex align-items-center me-3">
                    <span class="text-muted">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= amanRiwayat($_SESSION['nama'] ?? 'Mahasiswa'); ?>
                    </span>
                </li>
            </ul>
        </div>
    </nav>

    <!-- ==================================
         SIDEBAR
    =================================== -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <i class="bi bi-building-check me-2"></i>
                <span class="brand-text fw-bold">RuangTanggap</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-grid-1x2-fill"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_tambah.php" class="nav-link">
                            <i class="nav-icon bi bi-plus-circle"></i>
                            <p>Buat Laporan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="riwayat.php" class="nav-link active">
                            <i class="nav-icon bi bi-clock-history"></i>
                            <p>Riwayat Laporan</p>
                        </a>
                    </li>

                    <li class="nav-item">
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

    <!-- ==================================
         KONTEN UTAMA
    =================================== -->
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid py-4">

                <!-- JUDUL HALAMAN -->
                <div class="mb-4">
                    <h3 class="student-page-title mb-1">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Laporan Saya
                    </h3>

                    <p class="text-muted mb-0">
                        Daftar laporan kerusakan fasilitas yang pernah kamu kirim.
                    </p>
                </div>

                <!-- INFORMASI RIWAYAT -->
                <div class="history-info-banner mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-3"></i>

                        <div>
                            <strong>Pantau Perkembangan Laporanmu</strong>
                            <p class="mb-0">
                                Kamu dapat melihat status setiap laporan
                                dan memberikan feedback setelah laporan selesai ditangani.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- KARTU DAFTAR LAPORAN -->
                <div class="card student-card history-card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Daftar Laporan
                        </h5>

                        <span class="history-total">
                            <i class="bi bi-files me-1"></i>
                            <?= count($dataLaporan); ?> Laporan
                        </span>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped student-history-table mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Laporan</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Prioritas</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th width="17%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>

                            <?php if (!empty($dataLaporan)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dataLaporan as $laporan): ?>
                                    <?php
                                    // Mengecek apakah feedback sudah dikirim
                                    $sudahFeedback = 0;

                                    if ($laporan['status'] == 'Selesai') {

                                        $sudahFeedback = $db->countWhere("feedback", [
                                            'id_report' => $laporan['id_report'],
                                            'id_user' => $idUser
                                        ]);
                                    }
                                    ?>

                                    <tr>
                                        <!-- NOMOR -->
                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <!-- KODE LAPORAN -->
                                        <td>
                                            <span class="history-code">
                                                <?= amanRiwayat($laporan['kode_laporan']); ?>
                                            </span>
                                        </td>

                                        <!-- JUDUL -->
                                        <td>
                                            <span class="history-title">
                                                <?= amanRiwayat($laporan['judul']); ?>
                                            </span>
                                        </td>

                                        <!-- KATEGORI -->
                                        <td>
                                            <?= amanRiwayat($laporan['nama_category'] ?? '-'); ?>
                                        </td>

                                        <!-- PRIORITAS -->
                                        <td>
                                            <span class="badge <?= amanRiwayat(prioritasRiwayat($laporan['prioritas'])); ?>">
                                                <?= amanRiwayat($laporan['prioritas']); ?>
                                            </span>
                                        </td>

                                        <!-- TANGGAL -->
                                        <td>
                                            <?= !empty($laporan['created_at'])
                                                ? date('d-m-Y', strtotime($laporan['created_at']))
                                                : '-'; ?>
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <span class="badge <?= amanRiwayat(statusRiwayat($laporan['status'])); ?>">
                                                <?= amanRiwayat($laporan['status']); ?>
                                            </span>
                                        </td>

                                        <!-- AKSI -->
                                        <td>
                                            <?php if ($laporan['status'] == 'Selesai'): ?>
                                                <?php if ($sudahFeedback > 0): ?>
                                                    <span class="badge feedback-sent-badge">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Feedback Terkirim
                                                    </span>

                                                <?php else: ?>
                                                    <a href="feedback.php?id=<?= (int)$laporan['id_report']; ?>"
                                                       class="btn btn-sm btn-feedback">
                                                        <i class="bi bi-chat-dots me-1"></i>
                                                        Beri Feedback
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>

                                                <a href="detail_laporan.php?id=<?= (int)$laporan['id_report']; ?>"
                                                   class="btn btn-sm btn-history-detail">
                                                    <i class="bi bi-eye me-1"></i>
                                                    Detail
                                                </a>

                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-inbox history-empty-icon"></i>
                                        <h6 class="fw-bold mt-3">
                                            Belum Ada Laporan
                                        </h6>

                                        <p class="text-muted mb-3">
                                            Kamu belum pernah mengirim laporan kerusakan fasilitas.
                                        </p>

                                        <a href="laporan_tambah.php"
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Buat Laporan
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TOMBOL KEMBALI -->
                <div class="mt-3">
                    <a href="index.php" class="btn btn-history-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================================
         FOOTER
    =================================== -->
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
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

</body>
</html>
