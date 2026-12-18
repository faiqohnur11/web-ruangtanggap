
<?php
require_once '../config.php';
$db = new Database();

// PROSES HAPUS KATEGORI
if (isset($_GET['hapus'])) {

    $idKategori = $_GET['hapus'];

    // Cek apakah kategori sudah digunakan laporan
    $jumlahLaporan = $db->countWhere("reports", [
        'id_category' => $idKategori
    ]);

    if ($jumlahLaporan > 0) {

        echo "<script>
            alert('Kategori tidak bisa dihapus karena sudah digunakan dalam laporan!');
            window.location='index.php?page=kategori';
        </script>";
        exit;

    } else {

        $hapus = $db->del("categories", [
            'id_category' => $idKategori
        ]);

        if ($hapus) {
            echo "<script>
                alert('Kategori berhasil dihapus!');
                window.location='index.php?page=kategori';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Kategori gagal dihapus!');
                window.location='index.php?page=kategori';
            </script>";
            exit;
        }
    }
}

// PROSES TAMBAH KATEGORI
if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama_category']);

    if ($nama != '') {

        $simpan = $db->insert("categories", [
            'nama_category' => $nama
        ]);

        if ($simpan) {
            echo "<script>
                alert('Kategori berhasil ditambahkan!');
                window.location='index.php?page=kategori';
            </script>";
            exit;
        } else {
            echo "<script>alert('Kategori gagal ditambahkan!');</script>";
        }

    } else {
        echo "<script>alert('Nama kategori tidak boleh kosong!');</script>";
    }
}

// AMBIL DATA KATEGORI
$dataKategori = $db->show("categories");
?>

<!-- JUDUL HALAMAN -->
<div class="mb-4">
    <h3 class="student-page-title mb-1">
        <i class="bi bi-folder2-open me-2"></i>
        Manajemen Kategori
    </h3>

    <p class="admin-page-description mb-0">
        Kelola kategori kerusakan fasilitas kampus.
    </p>
</div>

<!-- FORM TAMBAH KATEGORI -->
<div class="card student-card mb-4">
    <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Kategori
        </h5>
    </div>

    <div class="card-body">
        <form method="POST" action="index.php?page=kategori">
            <div class="row align-items-end">
                <div class="col-md-8 mb-3">

                    <label class="form-label">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="nama_category"
                        class="form-control"
                        placeholder="Contoh: Fasilitas Perpustakaan"
                        required
                    >
                </div>

                <div class="col-md-4 mb-3">

                    <button type="submit"
                            name="tambah"
                            class="btn btn-primary">

                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Kategori
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- TABEL KATEGORI -->
<div class="card student-card">
    <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Kategori
        </h5>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped student-table mb-0">

            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th>Nama Kategori</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($dataKategori)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataKategori as $kategori): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($kategori['nama_category']); ?>
                            </td>

                            <td>

                                <a href="kategori_edit.php?id=<?= (int)$kategori['id_category']; ?>"
                                   class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <a href="index.php?page=kategori&hapus=<?= (int)$kategori['id_category']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">

                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="text-center py-4">

                            <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                            Belum ada kategori.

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
