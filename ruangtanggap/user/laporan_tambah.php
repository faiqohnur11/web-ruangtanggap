<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

// Mengambil data kategori
$kategori = $db->show("categories");

$pesanError = "";

// Fungsi keamanan output
function amanForm($data) {
    return htmlspecialchars((string)($data ?? ''), ENT_QUOTES, 'UTF-8');
}

// ==========================================
// PROSES SIMPAN LAPORAN
// ==========================================

if (isset($_POST['kirim'])) {

    $idUser = $_SESSION['id_user'];
    $idCategory = $_POST['id_category'] ?? '';
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $prioritas = $_POST['prioritas'] ?? 'Sedang';

    // Membuat kode laporan
    $kodeLaporan = "RT-" . date("Ymd") . "-" . rand(100, 999);

    $foto = null;

    // ======================================
    // PROSES UPLOAD FOTO
    // ======================================

    if (!empty($_FILES['foto']['name'])) {

        $namaAsli = basename($_FILES['foto']['name']);
        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensiDiizinkan)) {

            $pesanError = "Format foto harus JPG, JPEG, PNG, atau WEBP.";

        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {

            $pesanError = "Ukuran foto maksimal 2 MB.";

        } else {

            $namaFoto = time() . "_" . bin2hex(random_bytes(5)) . "." . $ekstensi;
            $tujuan = "../uploads/" . $namaFoto;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                $foto = $namaFoto;
            } else {
                $pesanError = "Foto gagal diunggah. Silakan coba kembali.";
            }
        }
    }

    // ======================================
    // SIMPAN DATA LAPORAN
    // ======================================

    if ($pesanError == "") {

        $simpan = $db->insert("reports", [
            'kode_laporan' => $kodeLaporan,
            'id_user' => $idUser,
            'id_category' => $idCategory,
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'lokasi' => $lokasi,
            'prioritas' => $prioritas,
            'foto' => $foto
        ]);

        if ($simpan) {

            echo "<script>
                alert('Laporan berhasil dikirim!');
                window.location='index.php';
            </script>";

            exit;

        } else {

            // Menghapus foto jika penyimpanan laporan gagal
            if ($foto != null && file_exists("../uploads/" . $foto)) {
                unlink("../uploads/" . $foto);
            }

            $pesanError = "Laporan gagal dikirim. Silakan coba kembali.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan | RuangTanggap</title>

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS RuangTanggap -->
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini student-form-page">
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
                        <?= amanForm($_SESSION['nama'] ?? 'Mahasiswa'); ?>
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
                        <a href="laporan_tambah.php" class="nav-link active">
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
                        <i class="bi bi-plus-circle me-2"></i>
                        Buat Laporan
                    </h3>

                    <p class="text-muted mb-0">
                        Isi formulir berikut untuk melaporkan kerusakan fasilitas kampus.
                    </p>
                </div>

                <!-- INFORMASI -->
                <div class="form-info-banner mb-4">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-info-circle-fill me-3"></i>

                        <div>
                            <strong>Informasi Pengisian</strong>

                            <p class="mb-0">
                                Pastikan informasi kerusakan yang kamu masukkan
                                sudah benar dan jelas agar laporan dapat segera
                                ditindaklanjuti oleh admin.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PESAN ERROR -->
                <?php if ($pesanError != ""): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?= amanForm($pesanError); ?>
                    </div>
                <?php endif; ?>

                <!-- FORM LAPORAN -->
                <div class="card student-card student-form-card">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Formulir Laporan Kerusakan
                        </h5>
                    </div>

                    <div class="card-body">
                        <form method="POST"
                              action=""
                              enctype="multipart/form-data">

                            <!-- JUDUL LAPORAN -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Judul Laporan
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="judul"
                                       class="form-control"
                                       placeholder="Contoh: AC Ruang Kelas Tidak Dingin"
                                       value="<?= amanForm($_POST['judul'] ?? ''); ?>"
                                       maxlength="150"
                                       required>

                                <small class="form-text">
                                    Tuliskan judul kerusakan secara singkat dan jelas.
                                </small>
                            </div>

                            <!-- KATEGORI -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Kategori Fasilitas
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="id_category"
                                        class="form-select"
                                        required>
                                    <option value="">Pilih Kategori Fasilitas</option>

                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= amanForm($k['id_category']); ?>"
                                            <?= (($_POST['id_category'] ?? '') == $k['id_category']) ? 'selected' : ''; ?>>
                                            <?= amanForm($k['nama_category']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Deskripsi Kerusakan
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea name="deskripsi"
                                          class="form-control"
                                          rows="5"
                                          placeholder="Jelaskan kondisi kerusakan fasilitas secara detail..."
                                          required><?= amanForm($_POST['deskripsi'] ?? ''); ?></textarea>
                                <small class="form-text">
                                    Jelaskan kerusakan yang terjadi agar admin lebih mudah memahami laporanmu.
                                </small>
                            </div>

                            <!-- LOKASI -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Lokasi Kerusakan
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="lokasi"
                                       class="form-control"
                                       placeholder="Contoh: Ruang Kelas A201"
                                       value="<?= amanForm($_POST['lokasi'] ?? ''); ?>"
                                       maxlength="150"
                                       required>
                            </div>

                            <!-- PRIORITAS -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Prioritas Kerusakan
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="prioritas"
                                        class="form-select"
                                        required>

                                    <option value="Rendah"
                                        <?= (($_POST['prioritas'] ?? 'Sedang') == 'Rendah') ? 'selected' : ''; ?>>
                                        Rendah
                                    </option>

                                    <option value="Sedang"
                                        <?= (($_POST['prioritas'] ?? 'Sedang') == 'Sedang') ? 'selected' : ''; ?>>
                                        Sedang
                                    </option>

                                    <option value="Tinggi"
                                        <?= (($_POST['prioritas'] ?? '') == 'Tinggi') ? 'selected' : ''; ?>>
                                        Tinggi
                                    </option>
                                </select>

                                <small class="form-text">
                                    Pilih tingkat prioritas sesuai kondisi kerusakan.
                                </small>
                            </div>

                            <!-- FOTO -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Foto Kerusakan
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>

                                <input type="file"
                                       name="foto"
                                       id="foto"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <small class="form-text">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>
                                <div id="namaFile" class="selected-file mt-2"></div>
                            </div>

                            <!-- TOMBOL -->
                            <div class="form-action mt-4 pt-3">
                                <button type="submit"
                                        name="kirim"
                                        class="btn btn-primary">

                                    <i class="bi bi-send me-1"></i>
                                    Kirim Laporan
                                </button>

                                <a href="index.php"
                                   class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali ke Dashboard
                                </a>
                            </div>
                        </form>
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
    // Menampilkan nama foto yang dipilih
    const inputFoto = document.getElementById('foto');
    const namaFile = document.getElementById('namaFile');

    inputFoto.addEventListener('change', function () {

        if (this.files.length > 0) {
            namaFile.innerHTML =
                '<i class="bi bi-image me-1"></i> ' +
                this.files[0].name;
        } else {
            namaFile.innerHTML = '';
        }

    });
</script>

</body>
</html>
