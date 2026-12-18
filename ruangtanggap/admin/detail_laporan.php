<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$idReport = (int) ($_GET['id'] ?? 0);

// Mengambil data laporan
$laporan = $db->get("reports", [
    'id_report' => $idReport
]);

if (!$laporan) {
    echo "<script>
        alert('Laporan tidak ditemukan!');
        window.location='index.php?page=laporan';
    </script>";
    exit;
}

// Mengambil data pelapor
$pelapor = $db->get("users", [
    'id_user' => $laporan['id_user']
]);

// Mengambil data kategori
$kategori = $db->get("categories", [
    'id_category' => $laporan['id_category']
]);

// Menggabungkan data menggunakan PHP
$laporan['nama_pelapor'] = $pelapor['nama'] ?? '-';
$laporan['nama_category'] = $kategori['nama_category'] ?? '-';

if (isset($_POST['simpan'])) {

    $statusLama = $laporan['status'];
    $statusBaru = $_POST['status'] ?? '';
    $catatan = trim($_POST['catatan_admin'] ?? '');

    $daftarStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

    if (!in_array($statusBaru, $daftarStatus, true)) {

        echo "<script>alert('Status tidak valid!');</script>";

    } else {

        $ubah = $db->save("reports", [
            'status' => $statusBaru,
            'catatan_admin' => $catatan
        ], [
            'id_report' => $idReport
        ]);

        if ($ubah) {

            if ($statusLama != $statusBaru) {
                $db->insert("report_history", [
                    'id_report' => $idReport,
                    'id_admin' => $_SESSION['id_user'],
                    'status_lama' => $statusLama,
                    'status_baru' => $statusBaru,
                    'catatan' => $catatan
                ]);
            }

            echo "<script>
                alert('Laporan berhasil diperbarui!');
                window.location='detail_laporan.php?id=" . $idReport . "';
            </script>";
            exit;

        } else {

            echo "<script>alert('Gagal memperbarui laporan!');</script>";

        }
    }
}

// Mengambil riwayat perubahan status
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

// Mengambil feedback jika laporan sudah diberi penilaian
$feedback = $db->get("feedback", [
    'id_report' => $idReport
]);

// Menentukan warna status
$statusClass = 'status-menunggu';

if ($laporan['status'] == 'Diproses') {
    $statusClass = 'status-diproses';
} elseif ($laporan['status'] == 'Selesai') {
    $statusClass = 'status-selesai';
} elseif ($laporan['status'] == 'Ditolak') {
    $statusClass = 'status-ditolak';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Laporan Admin | RuangTanggap</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<div class="container py-5">

    <!-- Judul Halaman -->
    <div class="mb-4">

        <h3 class="page-title">
            <i class="bi bi-clipboard-check me-2"></i>
            Detail Laporan Kerusakan
        </h3>

        <p class="page-description">
            Periksa laporan dan perbarui status penanganannya.
        </p>

    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="card detail-card mb-4">

        <div class="card-header">

            <h3 class="card-title">
                <i class="bi bi-file-earmark-text me-2"></i>
                <?= htmlspecialchars($laporan['kode_laporan']); ?>
            </h3>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered detail-table">

                    <tr>
                        <th>Nama Pelapor</th>
                        <td>
                            <?= htmlspecialchars($laporan['nama_pelapor'] ?? '-'); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Judul</th>
                        <td>
                            <?= htmlspecialchars($laporan['judul']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>
                            <?= htmlspecialchars($laporan['nama_category'] ?? '-'); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>
                            <?= nl2br(htmlspecialchars($laporan['deskripsi'])); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Lokasi</th>
                        <td>
                            <?= htmlspecialchars($laporan['lokasi']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Prioritas</th>
                        <td>
                            <?= htmlspecialchars($laporan['prioritas']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Status Saat Ini</th>
                        <td>
                            <span class="status-badge <?= $statusClass; ?>">
                                <?= htmlspecialchars($laporan['status']); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Laporan</th>
                        <td>
                            <?= date('d-m-Y H:i', strtotime($laporan['created_at'])); ?>
                        </td>
                    </tr>

                </table>

            </div>

            <!-- Foto Kerusakan -->
            <?php if (!empty($laporan['foto'])): ?>

                <div class="mt-4">

                    <h5 class="photo-title mb-3">
                        <i class="bi bi-image me-2"></i>
                        Foto Kerusakan
                    </h5>

                    <img
                        src="../uploads/<?= rawurlencode(basename($laporan['foto'])); ?>"
                        alt="Foto kerusakan"
                        class="report-photo"
                    >

                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- KELOLA STATUS -->
    <div class="card detail-card mb-4">

        <div class="card-header">

            <h3 class="card-title">
                <i class="bi bi-sliders me-2"></i>
                Kelola Status Laporan
            </h3>

        </div>

        <div class="card-body">

            <form method="post">

                <div class="mb-3">

                    <label class="form-label">
                        Status Penanganan
                    </label>

                    <select name="status" class="form-select" required>

                        <?php
                        $daftarStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

                        foreach ($daftarStatus as $status):
                        ?>

                            <option
                                value="<?= htmlspecialchars($status); ?>"
                                <?= $laporan['status'] == $status ? 'selected' : ''; ?>
                            >
                                <?= htmlspecialchars($status); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Catatan Admin
                    </label>

                    <textarea
                        name="catatan_admin"
                        class="form-control"
                        rows="4"
                        placeholder="Tuliskan keterangan penanganan laporan..."
                    ><?= htmlspecialchars($laporan['catatan_admin'] ?? ''); ?></textarea>

                </div>

                <button type="submit" name="simpan" class="btn btn-save">

                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan

                </button>

                <a href="index.php?page=laporan" class="btn btn-back">

                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Data Laporan

                </a>

            </form>

        </div>

    </div>

    <!-- RIWAYAT PERUBAHAN STATUS -->
    <div class="card detail-card">

        <div class="card-header">

            <h3 class="card-title">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Perubahan Status
            </h3>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover history-table">

                <thead>

                    <tr>
                        <th>No</th>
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
                                    <?= htmlspecialchars($h['status_lama'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($h['status_baru']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($h['catatan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($h['nama_admin'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y H:i', strtotime($h['created_at'])); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center empty-data">

                                <i class="bi bi-clock-history fs-4 d-block mb-2"></i>

                                Belum ada perubahan status.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
