<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// ==========================================
// PROSES PENCARIAN STATUS LAPORAN
// ==========================================
$hasilCari = null;
$pesanCari = "";

if (isset($_POST['cari_status'])) {

    $kode = trim($_POST['kode_laporan']);

    if ($kode == "") {
        $pesanCari = "Masukkan kode laporan terlebih dahulu.";
    } else {

        // Mengambil data laporan berdasarkan kode dan ID user
        $dataCari = $db->get("reports", [
            'kode_laporan' => $kode,
            'id_user' => $_SESSION['id_user']
        ]);

        if (!$dataCari) {
            $hasilCari = null;
            $pesanCari = "Kode laporan tidak ditemukan.";
        } else {

            // Mengambil data kategori
            $kategoriCari = $db->get("categories", [
                'id_category' => $dataCari['id_category']
            ]);

            // Menggabungkan data kategori
            $dataCari['nama_category'] = $kategoriCari['nama_category'] ?? '-';

            $hasilCari = $dataCari;
        }
    }
}

// ==========================================
// DATA DASHBOARD MAHASISWA
// ==========================================
$idUser = $_SESSION['id_user'];

$totalLaporan = $db->countWhere("reports", [
    "id_user" => $idUser
]);

$totalMenunggu = $db->countWhere("reports", [
    "id_user" => $idUser,
    "status" => "Menunggu"
]);

$totalDiproses = $db->countWhere("reports", [
    "id_user" => $idUser,
    "status" => "Diproses"
]);

$totalSelesai = $db->countWhere("reports", [
    "id_user" => $idUser,
    "status" => "Selesai"
]);

// ==========================================
// MENGAMBIL 5 LAPORAN TERBARU
// ==========================================
$laporanTerbaru = $db->sql(
    "SELECT * FROM reports
     WHERE id_user = ?
     ORDER BY id_report DESC
     LIMIT 5",
    [$idUser]
);

// Mengambil seluruh data kategori
$dataKategori = $db->sql("
    SELECT * FROM categories
");

// Menyimpan kategori berdasarkan ID
$daftarKategori = [];
foreach ($dataKategori as $kategori) {
    $daftarKategori[$kategori['id_category']] = $kategori;
}

// Menggabungkan data laporan dengan kategori
foreach ($laporanTerbaru as &$laporan) {
    $idKategori = $laporan['id_category'];

    $laporan['nama_category'] = $daftarKategori[$idKategori]['nama_category'] ?? '-';
}
unset($laporan);

// ==========================================
// FUNGSI KEAMANAN OUTPUT
// ==========================================
function aman($data) {
    return htmlspecialchars((string)($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function warnaStatus($status) {
    switch ($status) {
        case 'Menunggu':
            return 'status-menunggu';

        case 'Diproses':
            return 'status-diproses';

        case 'Selesai':
            return 'status-selesai';

        default:
            return 'status-default';
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Mahasiswa | RuangTanggap</title>

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS RuangTanggap -->
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini student-dashboard">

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
                        <?= aman($_SESSION['nama'] ?? 'Mahasiswa'); ?>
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
                        <a href="index.php" class="nav-link active">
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
                        <a href="riwayat.php" class="nav-link">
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
                        <i class="bi bi-grid-1x2-fill me-2"></i>
                        Dashboard Mahasiswa
                    </h3>

                    <p class="text-muted mb-0">
                        Selamat datang di RuangTanggap.
                        Pantau laporan kerusakan fasilitas kampusmu di sini.
                    </p>
                </div>

                <!-- ==================================
                     STATISTIK LAPORAN
                =================================== -->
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

                            <a href="riwayat.php" class="small-box-footer">
                                Lihat riwayat
                                <i class="bi bi-arrow-right-circle ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- MENUNGGU -->
                    <div class="col-lg-3 col-md-6">
                        <div class="small-box student-stat stat-waiting">
                            <div class="inner">
                                <h3><?= (int)$totalMenunggu; ?></h3>
                                <p>Menunggu</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-hourglass-split"></i>
                            </div>

                            <a href="riwayat.php" class="small-box-footer">
                                Lihat riwayat
                                <i class="bi bi-arrow-right-circle ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- DIPROSES -->
                    <div class="col-lg-3 col-md-6">
                        <div class="small-box student-stat stat-process">
                            <div class="inner">
                                <h3><?= (int)$totalDiproses; ?></h3>
                                <p>Diproses</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>

                            <a href="riwayat.php" class="small-box-footer">
                                Lihat riwayat
                                <i class="bi bi-arrow-right-circle ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- SELESAI -->
                    <div class="col-lg-3 col-md-6">
                        <div class="small-box student-stat stat-done">
                            <div class="inner">
                                <h3><?= (int)$totalSelesai; ?></h3>
                                <p>Selesai</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>

                            <a href="riwayat.php" class="small-box-footer">
                                Lihat riwayat
                                <i class="bi bi-arrow-right-circle ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ==================================
                     BANNER BUAT LAPORAN
                =================================== -->
                <div class="card student-card student-create-card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="fw-bold mb-2">
                                    <i class="bi bi-megaphone me-2"></i>
                                    Ada fasilitas kampus yang rusak?
                                </h4>

                                <p class="mb-0">
                                    Bantu kami menjaga kenyamanan kampus.
                                    Sampaikan laporan kerusakan fasilitas
                                    agar segera ditindaklanjuti.
                                </p>
                            </div>

                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="laporan_tambah.php"
                                   class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Buat Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==================================
                     PENCARIAN STATUS LAPORAN
                =================================== -->
                <div class="card student-card mb-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-search me-2"></i>
                            Cari Status Laporan
                        </h5>
                    </div>

                    <div class="card-body">
                        <p class="text-muted">
                            Masukkan kode laporan untuk mengetahui
                            perkembangan penanganan laporanmu.
                        </p>

                        <form method="POST" action="index.php">
                            <div class="row g-2">
                                <div class="col-md-9">
                                    <input type="text"
                                           name="kode_laporan"
                                           class="form-control"
                                           placeholder="Contoh: RT-20261207-892"
                                           value="<?= aman($_POST['kode_laporan'] ?? ''); ?>"
                                           required>
                                </div>

                                <div class="col-md-3">
                                    <button type="submit"
                                            name="cari_status"
                                            class="btn btn-primary w-100">

                                        <i class="bi bi-search me-1"></i>
                                        Cari Status
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- PESAN PENCARIAN -->
                        <?php if ($pesanCari != ""): ?>
                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                <?= aman($pesanCari); ?>
                            </div>
                        <?php endif; ?>

                        <!-- HASIL PENCARIAN -->
                        <?php if ($hasilCari): ?>
                            <div id="hasilPencarian" class="search-result-box mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">
                                        <i class="bi bi-file-earmark-check me-2"></i>
                                        Hasil Pencarian
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            onclick="tutupHasilPencarian()">
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <tr>
                                            <th width="30%">Kode Laporan</th>
                                            <td><?= aman($hasilCari['kode_laporan']); ?></td>
                                        </tr>

                                        <tr>
                                            <th>Judul Laporan</th>
                                            <td><?= aman($hasilCari['judul']); ?></td>
                                        </tr>

                                        <tr>
                                            <th>Kategori</th>
                                            <td><?= aman($hasilCari['nama_category'] ?? '-'); ?></td>
                                        </tr>

                                        <tr>
                                            <th>Lokasi</th>
                                            <td><?= aman($hasilCari['lokasi']); ?></td>
                                        </tr>

                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                <span class="badge <?= aman(warnaStatus($hasilCari['status'])); ?>">
                                                    <?= aman($hasilCari['status']); ?>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Catatan Admin</th>
                                            <td>
                                                <?= !empty($hasilCari['catatan_admin'])
                                                    ? nl2br(aman($hasilCari['catatan_admin']))
                                                    : 'Belum ada catatan dari admin.'; ?>
                                            </td>
                                        </tr>

                                    </table>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- ==================================
                     LAPORAN TERBARU
                =================================== -->
                <div class="card student-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Laporan Terbaru
                        </h5>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped student-table mb-0">
                            <thead>
                                <tr>
                                    <th width="6%">No</th>
                                    <th>Kode Laporan</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($laporanTerbaru)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($laporanTerbaru as $laporan): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <span class="fw-semibold">
                                                    <?= aman($laporan['kode_laporan']); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= aman($laporan['judul']); ?>
                                            </td>

                                            <td>
                                                <?= aman($laporan['nama_category'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <span class="badge <?= aman(warnaStatus($laporan['status'])); ?>">
                                                    <?= aman($laporan['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Belum ada laporan yang dibuat.
                                            <div class="mt-2">

                                                <a href="laporan_tambah.php"
                                                   class="btn btn-sm btn-primary">
                                                    Buat Laporan Pertama
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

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
<script>
    function tutupHasilPencarian() {
        const hasil = document.getElementById('hasilPencarian');

        if (hasil) {
            hasil.style.display = 'none';
        }
    }
</script>
</body>
</html>
