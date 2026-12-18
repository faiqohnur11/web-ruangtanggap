<?php
require_once '../config.php';
$db = new Database();

// Mengambil seluruh data feedback
$dataFeedback = $db->sql(" 
    SELECT * FROM feedback
    ORDER BY id_feedback DESC
");

// Mengambil seluruh data pengguna
$dataPengguna = $db->sql("
    SELECT * FROM users
");

// Mengambil seluruh data laporan
$dataLaporan = $db->sql("
    SELECT * FROM reports
");

// Menyimpan data pengguna berdasarkan ID
$daftarPengguna = [];

foreach ($dataPengguna as $pengguna) {
    $daftarPengguna[$pengguna['id_user']] = $pengguna;
}

// Menyimpan data laporan berdasarkan ID
$daftarLaporan = [];

foreach ($dataLaporan as $laporan) {
    $daftarLaporan[$laporan['id_report']] = $laporan;
}

// Menghubungkan data feedback dengan pengguna dan laporan
foreach ($dataFeedback as &$feedback) {

    $idUser = $feedback['id_user'];
    $idReport = $feedback['id_report'];

    $feedback['nama'] = $daftarPengguna[$idUser]['nama'] ?? '-';
    $feedback['kode_laporan'] = $daftarLaporan[$idReport]['kode_laporan'] ?? '-';
    $feedback['judul'] = $daftarLaporan[$idReport]['judul'] ?? '-';
}

unset($feedback);
?>

<!-- JUDUL HALAMAN -->
<div class="mb-4">
    <h3 class="student-page-title mb-1">
        <i class="bi bi-chat-square-text me-2"></i>
        Feedback Mahasiswa
    </h3>

    <p class="admin-page-description mb-0">
        Daftar penilaian dan komentar dari mahasiswa.
    </p>
</div>

<!-- CARD FEEDBACK -->
<div class="card student-card">
    <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-chat-dots me-2"></i>
            Daftar Feedback
        </h5>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped student-table mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Mahasiswa</th>
                    <th>Kode Laporan</th>
                    <th>Judul Laporan</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($dataFeedback)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataFeedback as $feedback): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($feedback['nama'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($feedback['kode_laporan'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($feedback['judul'] ?? '-'); ?>
                            </td>

                            <td>
                                <span class="text-warning">
                                    <?= str_repeat('★', (int)$feedback['rating']); ?>
                                </span>

                                (<?= (int)$feedback['rating']; ?>/5)
                            </td>

                            <td>
                                <?= htmlspecialchars($feedback['komentar'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= !empty($feedback['created_at'])
                                    ? date('d-m-Y', strtotime($feedback['created_at']))
                                    : '-'; ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center py-4">

                            <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                            Belum ada feedback dari mahasiswa.

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
<!-- TOMBOL KEMBALI -->
<div class="mt-3">
    <a href="index.php?page=dashboard" class="btn btn-history-back">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Dashboard
    </a>
</div>
