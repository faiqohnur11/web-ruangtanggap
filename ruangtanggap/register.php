<?php
session_start();
error_reporting(0);

require_once 'config.php';
$db = new Database();

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);

    $cek = $db->countWhere("users", [
        'username' => $username
    ]);

    if ($cek > 0) {

        echo "<script>alert('Username sudah digunakan!');</script>";

    } else {

        $simpan = $db->insert("users", [
            'nama' => $nama,
            'username' => $username,
            'password' => $password,
            'role' => 'user'
        ]);

        if ($simpan) {
            echo "<script>
                alert('Pendaftaran berhasil! Silakan login.');
                window.location='index.php';
            </script>";
        } else {
            echo "<script>alert('Pendaftaran gagal!');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Akun | RuangTanggap</title>

    <link rel="stylesheet" href="./assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/css/ruangtanggap.css?v=2">
</head>

<body class="login-page ruangtanggap-login">

    <main class="login-box">

        <div class="login-brand">
            <div class="login-brand-icon">
                <i class="bi bi-buildings"></i>
            </div>

            <h1>RuangTanggap</h1>

            <p>Sistem Pelaporan Kerusakan Fasilitas Kampus</p>
        </div>

        <div class="card login-custom-card">

            <div class="card-body">

                <div class="login-heading">
                    <h4>Buat Akun Baru</h4>
                    <p>Silakan lengkapi data untuk mendaftar.</p>
                </div>

                <form method="post">

                    <div class="mb-3">
                        <label for="registerNama" class="form-label">
                            Nama Lengkap
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                id="registerNama"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="registerUsername" class="form-label">
                            Username
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person-badge"></i>
                            </span>

                            <input
                                type="text"
                                id="registerUsername"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="registerPassword" class="form-label">
                            Password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                id="registerPassword"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        name="daftar"
                        class="btn login-submit-btn w-100"
                    >
                        <i class="bi bi-person-plus me-2"></i>
                        Daftar
                    </button>

                </form>

                <div class="login-divider">
                    <span>Sudah memiliki akun?</span>
                </div>

                <a href="index.php" class="login-register-link">
                    Login di sini
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>
        </div>

        <p class="login-footer">
            &copy; <?= date('Y'); ?> RuangTanggap
            <br>
            Bersama menjaga fasilitas kampus
        </p>

    </main>

    <script src="./assets/js/adminlte.js"></script>

</body>
</html>

