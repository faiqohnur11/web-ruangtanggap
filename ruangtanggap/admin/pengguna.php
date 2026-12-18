<?php
require_once '../config.php';

$db = new Database();

$dataPengguna = $db->sql("
    SELECT id_user, nama, username, created_at
    FROM users
    WHERE role = ?
    ORDER BY id_user DESC
", ['user']);
?>

<!-- JUDUL HALAMAN -->
<div class="mb-4">
    <h3 class="student-page-title mb-1">
        <i class="bi bi-people me-2"></i>
        Manajemen Pengguna
    </h3>

    <p class="admin-page-description mb-0">
        Daftar mahasiswa yang telah terdaftar pada sistem RuangTanggap.
    </p>
</div>

<!-- CARD DAFTAR PENGGUNA -->
<div class="card student-card">
    <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-person-lines-fill me-2"></i>
            Daftar Pengguna
        </h5>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped student-table mb-0">

            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Tanggal Daftar</th>
                    <th width="15%">Role</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($dataPengguna)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($dataPengguna as $pengguna): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($pengguna['nama']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pengguna['username']); ?>
                            </td>

                            <td>
                                <?= !empty($pengguna['created_at'])
                                    ? date('d-m-Y', strtotime($pengguna['created_at']))
                                    : '-'; ?>
                            </td>

                            <td>
                                <span class="user-role-badge">
                                    <i class="bi bi-person-fill"></i>
                                    User
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center py-4">

                            <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                            Belum ada pengguna yang terdaftar.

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