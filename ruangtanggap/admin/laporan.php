<?php
require_once '../config.php';
$db = new Database();

// Mengambil seluruh data laporan
$dataLaporan = $db->sql("
    SELECT * FROM reports
    ORDER BY id_report DESC
");

// Mengambil seluruh data pengguna
$dataPengguna = $db->sql("
    SELECT * FROM users
");

// Mengambil seluruh data kategori
$dataKategori = $db->sql("
    SELECT * FROM categories
");

// Menyimpan data pengguna berdasarkan ID
$daftarPengguna = [];
foreach ($dataPengguna as $pengguna) {
    $daftarPengguna[$pengguna['id_user']] = $pengguna;
}

// Menyimpan data kategori berdasarkan ID
$daftarKategori = [];
foreach ($dataKategori as $kategori) {
    $daftarKategori[$kategori['id_category']] = $kategori;
}

// Menghubungkan data laporan dengan pengguna dan kategori
foreach ($dataLaporan as &$laporan) {
    $idUser = $laporan['id_user'];
    $idKategori = $laporan['id_category'];

    $laporan['nama'] = $daftarPengguna[$idUser]['nama'] ?? '-';
    $laporan['nama_category'] = $daftarKategori[$idKategori]['nama_category'] ?? '-';
}
unset($laporan);
?>


<!-- JUDUL HALAMAN -->
<div class="mb-4">
    <h3 class="student-page-title mb-1">
        <i class="bi bi-clipboard-data me-2"></i>
        Data Laporan Kerusakan
    </h3>

    <p class="admin-page-description mb-0">
        Daftar laporan kerusakan fasilitas kampus yang dikirim oleh mahasiswa.
    </p>
</div>

<!-- CARD TABEL LAPORAN -->
<div class="card student-card">
    <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Semua Laporan
        </h5>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped student-table mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Laporan</th>
                    <th>Pelapor</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($dataLaporan)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataLaporan as $laporan): ?>

                        <?php
                        $statusClass = 'status-menunggu';

                        if ($laporan['status'] == 'Diproses') {
                            $statusClass = 'status-diproses';
                        } elseif ($laporan['status'] == 'Selesai') {
                            $statusClass = 'status-selesai';
                        } elseif ($laporan['status'] == 'Ditolak') {
                            $statusClass = 'status-ditolak';
                        }
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($laporan['kode_laporan']); ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($laporan['nama'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($laporan['judul']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($laporan['nama_category'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($laporan['lokasi']); ?>
                            </td>

                            <td>
                                <span class="badge <?= $statusClass; ?>">
                                    <?= htmlspecialchars($laporan['status']); ?>
                                </span>
                            </td>

                            <td>
                                <a href="detail_laporan.php?id=<?= (int)$laporan['id_report']; ?>"
                                   class="btn btn-sm btn-primary">

                                    <i class="bi bi-eye me-1"></i>
                                    Detail

                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center py-4">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada laporan kerusakan.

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
