
<?php
require_once '../config.php';
$db = new Database();

$idKategori = $_GET['id'] ?? 0;

$kategori = $db->get("categories", [
    'id_category' => $idKategori
]);

if (!$kategori) {
    echo "<script>
        alert('Kategori tidak ditemukan!');
        window.location='index.php?page=kategori';
    </script>";
    exit;
}

// Proses update kategori
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama_category']);

    if ($nama != '') {

        $ubah = $db->save("categories", [
            'nama_category' => $nama
        ], [
            'id_category' => $idKategori
        ]);

        if ($ubah) {
            echo "<script>
                alert('Kategori berhasil diperbarui!');
                window.location='index.php?page=kategori';
            </script>";
            exit;
        } else {
            echo "<script>alert('Kategori gagal diperbarui!');</script>";
        }

    } else {
        echo "<script>alert('Nama kategori tidak boleh kosong!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori | RuangTanggap</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="category-page">
<div class="container-fluid p-4">

    <!-- Judul Halaman -->
    <div class="mb-4">
        <h3 class="category-title">
            <i class="bi bi-pencil-square"></i>
            Edit Kategori
        </h3>

        <p class="category-description">
            Ubah nama kategori fasilitas kampus.
        </p>
    </div>

    <!-- Card Form Edit -->
    <div class="card category-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-folder2-open me-2"></i>
                Form Edit Kategori
            </h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-tag me-1"></i>
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="nama_category"
                        class="form-control"
                        value="<?= htmlspecialchars($kategori['nama_category']); ?>"
                        placeholder="Masukkan nama kategori"
                        required
                    >
                </div>

                <!-- Tombol -->
                <div class="d-flex flex-wrap gap-2">

                    <button type="submit" name="update" class="btn category-add-btn">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="index.php?page=kategori" class="btn category-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
