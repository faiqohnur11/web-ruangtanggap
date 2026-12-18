<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$idUser = $_SESSION['id_user'];
$idReport = (int)($_GET['id'] ?? 0);

// ==========================================
// MENGAMBIL DATA LAPORAN
// ==========================================

$laporan = $db->get("reports", [
    'id_report' => $idReport,
    'id_user' => $idUser
]);

if (!$laporan) {
    echo "<script>
        alert('Laporan tidak ditemukan!');
        window.location='riwayat.php';
    </script>";
    exit;
}

// Mengambil data kategori
$kategori = $db->get("categories", [
    'id_category' => $laporan['id_category']
]);

// Menggabungkan data kategori menggunakan PHP
$laporan['nama_category'] = $kategori['nama_category'] ?? '-';

// ==========================================
// MENGAMBIL RIWAYAT PERUBAHAN STATUS
// ==========================================

$history = $db->sql("
    SELECT * FROM report_history
    WHERE id_report = ?
    ORDER BY id_history DESC
", [$idReport]);

// Mengambil nama admin untuk setiap riwayat
foreach ($history as &$h) {
    $admin = $db->get("users", [
        'id_user' => $h['id_admin']
    ]);

    $h['nama_admin'] = $admin['nama'] ?? '-';
}
unset($h);

// ==========================================
// MENGAMBIL FEEDBACK MILIK USER
// ==========================================

$feedback = $db->get("feedback", [
    'id_report' => $idReport,
    'id_user' => $idUser
]);


$pesanFeedback = "";

// ==========================================
// PROSES PENYIMPANAN FEEDBACK
// ==========================================

if (isset($_POST['kirim_feedback'])) {

    $rating = (int)($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    if ($laporan['status'] != 'Selesai') {

        $pesanFeedback = "Laporan belum selesai sehingga feedback belum dapat diberikan.";

    } elseif ($feedback) {

        $pesanFeedback = "Feedback sudah pernah diberikan.";

    } elseif ($rating < 1 || $rating > 5) {

        $pesanFeedback = "Silakan pilih rating antara 1 sampai 5.";

    } else {

        $simpanFeedback = $db->insert("feedback", [
            'id_report' => $idReport,
            'id_user' => $idUser,
            'rating' => $rating,
            'komentar' => $komentar
        ]);

        if ($simpanFeedback) {

            echo "<script>
                alert('Terima kasih! Feedback berhasil dikirim.');
                window.location='detail_laporan.php?id=" . $idReport . "';
            </script>";

            exit;

        } else {

            $pesanFeedback = "Feedback gagal dikirim. Silakan coba kembali.";
        }
    }
}

// ==========================================
// FUNGSI KEAMANAN OUTPUT
// ==========================================

function amanDetail($data) {
    return htmlspecialchars((string)($data ?? ''), ENT_QUOTES, 'UTF-8');
}

// ==========================================
// FUNGSI WARNA STATUS
// ==========================================

function warnaStatusDetail($status) {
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

// ==========================================
// FUNGSI WARNA PRIORITAS
// ==========================================

function warnaPrioritasDetail($prioritas) {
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

    <title>Detail Laporan | RuangTanggap</title>

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS RuangTanggap -->
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini student-detail-page">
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
                        <?= amanDetail($_SESSION['nama'] ?? 'Mahasiswa'); ?>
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
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Detail Laporan
                    </h3>

                    <p class="text-muted mb-0">
                        Informasi lengkap laporan kerusakan fasilitas kampus.
                    </p>
                </div>

                <!-- KODE LAPORAN -->
                <div class="detail-code-banner mb-4">
                    <div>
                        <span class="detail-code-label">Kode Laporan</span>

                        <h5 class="mb-0">
                            <?= amanDetail($laporan['kode_laporan']); ?>
                        </h5>
                    </div>

                    <div class="text-md-end mt-2 mt-md-0">
                        <span class="detail-code-label">Status Laporan</span>
                        <div>
                            <span class="badge <?= amanDetail(warnaStatusDetail($laporan['status'])); ?>">
                                <?= amanDetail($laporan['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- ==================================
                     INFORMASI LAPORAN
                =================================== -->
                <div class="card student-detail-card mb-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Informasi Laporan
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered student-detail-table mb-0">
                                <tr>
                                    <th width="28%">Judul Laporan</th>
                                    <td><?= amanDetail($laporan['judul']); ?></td>
                                </tr>

                                <tr>
                                    <th>Kategori</th>
                                    <td><?= amanDetail($laporan['nama_category'] ?? '-'); ?></td>
                                </tr>

                                <tr>
                                    <th>Deskripsi</th>
                                    <td><?= nl2br(amanDetail($laporan['deskripsi'])); ?></td>
                                </tr>

                                <tr>
                                    <th>Lokasi</th>
                                    <td><?= amanDetail($laporan['lokasi']); ?></td>
                                </tr>

                                <tr>
                                    <th>Prioritas</th>
                                    <td>
                                        <span class="badge <?= amanDetail(warnaPrioritasDetail($laporan['prioritas'])); ?>">
                                            <?= amanDetail($laporan['prioritas']); ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Laporan</th>
                                    <td>
                                        <?= !empty($laporan['created_at'])
                                            ? date('d-m-Y H:i', strtotime($laporan['created_at']))
                                            : '-'; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge <?= amanDetail(warnaStatusDetail($laporan['status'])); ?>">
                                            <?= amanDetail($laporan['status']); ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Catatan Admin</th>
                                    <td>
                                        <?= !empty($laporan['catatan_admin'])
                                            ? nl2br(amanDetail($laporan['catatan_admin']))
                                            : 'Belum ada catatan dari admin.'; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ==================================
                     FOTO KERUSAKAN
                =================================== -->
                <?php if (!empty($laporan['foto'])): ?>
                    <div class="card student-detail-card mb-4">
                        <div class="card-header">
                            <h5 class="card-title fw-bold mb-0">
                                <i class="bi bi-image me-2"></i>
                                Foto Kerusakan
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="detail-photo-wrapper">
                                <img
                                    src="../uploads/<?= rawurlencode(basename($laporan['foto'])); ?>"
                                    alt="Foto kerusakan fasilitas"
                                    class="detail-report-photo"
                                >
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ==================================
                     RIWAYAT PERUBAHAN STATUS
                =================================== -->
                <div class="card student-detail-card mb-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Perubahan Status
                        </h5>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped student-detail-table mb-0">

                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Status Lama</th>
                                    <th>Status Baru</th>
                                    <th>Catatan</th>
                                    <th>Admin</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($history)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($history as $h): ?>

                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= amanDetail($h['status_lama'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <span class="badge <?= amanDetail(warnaStatusDetail($h['status_baru'])); ?>">
                                                    <?= amanDetail($h['status_baru']); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= !empty($h['catatan'])
                                                    ? nl2br(amanDetail($h['catatan']))
                                                    : '-'; ?>
                                            </td>

                                            <td>
                                                <?= amanDetail($h['nama_admin'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= !empty($h['created_at'])
                                                    ? date('d-m-Y H:i', strtotime($h['created_at']))
                                                    : '-'; ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            Belum ada perubahan status dari admin.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- ==================================
                     FEEDBACK LAPORAN
                =================================== -->
                <div class="card student-detail-card mb-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-chat-square-text me-2"></i>
                            Feedback Penanganan Laporan
                        </h5>
                    </div>

                    <div class="card-body">
                        <?php if ($pesanFeedback != ""): ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                <?= amanDetail($pesanFeedback); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($laporan['status'] == 'Selesai'): ?>
                            <?php if (!$feedback): ?>
                                <div class="feedback-info mb-3">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Laporan sudah selesai ditangani.
                                    Silakan berikan penilaian terhadap penanganannya.
                                </div>

                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Rating Pelayanan
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select name="rating"
                                                class="form-select"
                                                required>
                                            <option value="">Pilih Rating</option>
                                            <option value="1">1 - Sangat Kurang</option>
                                            <option value="2">2 - Kurang</option>
                                            <option value="3">3 - Cukup</option>
                                            <option value="4">4 - Baik</option>
                                            <option value="5">5 - Sangat Baik</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Komentar
                                        </label>

                                        <textarea
                                            name="komentar"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Tuliskan pendapatmu tentang penanganan laporan..."
                                        ></textarea>
                                    </div>

                                    <button type="submit"
                                            name="kirim_feedback"
                                            class="btn btn-feedback-submit">
                                        <i class="bi bi-send me-1"></i>
                                        Kirim Feedback
                                    </button>
                                </form>
                            <?php else: ?>

                                <div class="feedback-success mb-3">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Feedback sudah berhasil diberikan. Terima kasih atas penilaianmu!
                                </div>

                                <div class="feedback-result">
                                    <div class="mb-3">

                                        <label class="form-label fw-semibold">
                                            Rating Pelayanan
                                        </label>

                                        <div class="feedback-rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>

                                                <?php if ($i <= (int)$feedback['rating']): ?>
                                                    <i class="bi bi-star-fill"></i>
                                                <?php else: ?>
                                                    <i class="bi bi-star"></i>
                                                <?php endif; ?>

                                            <?php endfor; ?>

                                            <span class="ms-2">
                                                <?= (int)$feedback['rating']; ?>/5
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="form-label fw-semibold">
                                            Komentar
                                        </label>

                                        <div class="feedback-comment">
                                            <?= !empty($feedback['komentar'])
                                                ? nl2br(amanDetail($feedback['komentar']))
                                                : 'Tidak ada komentar.'; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php endif; ?>

                        <?php else: ?>

                            <div class="feedback-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Feedback dapat diberikan setelah laporan berstatus Selesai.
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- TOMBOL KEMBALI -->
                <div class="mb-3">
                    <a href="riwayat.php" class="btn btn-detail-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Riwayat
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
