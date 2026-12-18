<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();

$idReport = $_GET['id'] ?? 0;
$idUser = $_SESSION['id_user'];

$laporan = $db->sql("
    SELECT * FROM reports
    WHERE id_report = ? AND id_user = ?
", [$idReport, $idUser]);

if (!$laporan) {
    echo "<script>alert('Laporan tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}

$laporan = $laporan[0];

if ($laporan['status'] != 'Selesai') {
    echo "<script>alert('Feedback hanya bisa diberikan setelah laporan selesai!'); window.location='riwayat.php';</script>";
    exit;
}

$feedback = $db->get("feedback", [
    'id_report' => $idReport,
    'id_user' => $idUser
]);

if ($feedback) {
    echo "<script>alert('Feedback untuk laporan ini sudah dikirim!'); window.location='riwayat.php';</script>";
    exit;
}

if (isset($_POST['kirim_feedback'])) {

    $rating = (int) ($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    if ($rating < 1 || $rating > 5) {
        echo "<script>alert('Silakan pilih rating!');</script>";
    } else {

        $simpan = $db->insert("feedback", [
            'id_report' => $idReport,
            'id_user' => $idUser,
            'rating' => $rating,
            'komentar' => $komentar
        ]);

        if ($simpan) {
            echo "<script>
                alert('Feedback berhasil dikirim!');
                window.location='riwayat.php';
            </script>";
            exit;
        } else {
            echo "<script>alert('Feedback gagal dikirim!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Beri Feedback | RuangTanggap</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/ruangtanggap.css?v=2">
</head>

<body class="feedback-form-page">

    <div class="feedback-form-container">

        <!-- HEADER -->
        <div class="feedback-page-heading">
            <div class="feedback-heading-icon">
                <i class="bi bi-chat-square-heart"></i>
            </div>

            <div>
                <h3>Beri Feedback</h3>
                <p>Bagikan pengalamanmu terhadap penanganan laporan fasilitas kampus.</p>
            </div>
        </div>

        <!-- CARD FEEDBACK -->
        <div class="card feedback-form-card">

            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Form Feedback Mahasiswa
                </h5>
            </div>

            <div class="card-body">

                <!-- INFORMASI LAPORAN -->
                <div class="feedback-report-info">

                    <div class="feedback-info-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div class="feedback-info-content">
                        <span class="feedback-info-label">Laporan yang ditangani</span>

                        <h5>
                            <?= htmlspecialchars($laporan['judul']); ?>
                        </h5>

                        <p>
                            <i class="bi bi-ticket-perforated me-1"></i>
                            <?= htmlspecialchars($laporan['kode_laporan']); ?>
                        </p>
                    </div>

                    <span class="feedback-completed-badge">
                        <i class="bi bi-check-circle me-1"></i>
                        Selesai
                    </span>

                </div>

                <hr class="feedback-divider">

                <!-- FORM -->
                <form method="POST">

                    <div class="mb-4">
                        <label class="form-label">
                            Rating Pelayanan
                        </label>

                        <p class="feedback-hint">
                            Bagaimana penilaianmu terhadap penanganan laporan ini?
                        </p>

                        <select name="rating" class="form-select" required>
                            <option value="">Pilih Rating</option>
                            <option value="5">5 - Sangat Puas</option>
                            <option value="4">4 - Puas</option>
                            <option value="3">3 - Cukup Puas</option>
                            <option value="2">2 - Kurang Puas</option>
                            <option value="1">1 - Tidak Puas</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Komentar
                            <span class="feedback-optional">(Opsional)</span>
                        </label>

                        <textarea
                            name="komentar"
                            class="form-control"
                            rows="5"
                            placeholder="Tuliskan pendapatmu tentang penanganan laporan ini..."
                        ></textarea>
                    </div>

                    <div class="feedback-form-actions">

                        <button
                            type="submit"
                            name="kirim_feedback"
                            class="btn feedback-submit-btn"
                        >
                            <i class="bi bi-send me-2"></i>
                            Kirim Feedback
                        </button>

                        <a href="riwayat.php" class="btn feedback-cancel-btn">
                            <i class="bi bi-arrow-left me-2"></i>
                            Kembali
                        </a>

                    </div>

                </form>

            </div>
        </div>

        <div class="feedback-page-footer">
            <i class="bi bi-leaf me-1"></i>
            RuangTanggap — Bersama menjaga fasilitas kampus
        </div>

    </div>

</body>
</html>