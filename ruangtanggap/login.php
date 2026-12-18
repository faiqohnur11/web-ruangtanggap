<?php
session_start();
error_reporting(0);

if (isset($_POST['clogin'])) {

    $tuser = $_POST['tuser'];
    $tpass = md5($_POST['tpass']);

    require_once 'config.php';
    $db = new Database();

    $ada = $db->countWhere("users", [
        'username' => $tuser,
        'password' => $tpass
    ]);

    if ($ada > 0) {

        $d = $db->get("users", [
            'username' => $tuser
        ]);

        $role = $d['role'];

        if ($role == 'admin' || $role == 'user') {

            $_SESSION[$role] = true;
            $_SESSION['id_user'] = $d['id_user'];
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['username'] = $d['username'];

            header("location: ./$role");
            exit;

        } else {
            echo "<script>alert('Role akun tidak valid!');</script>";
        }

    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | RuangTanggap</title>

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
                    <h4>Selamat Datang!</h4>
                    <p>Silakan masuk menggunakan akun Anda.</p>
                </div>

                <form method="post" action="">

                    <div class="mb-3">
                        <label for="loginUsername" class="form-label">
                            Username
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                id="loginUsername"
                                name="tuser"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="loginPassword" class="form-label">
                            Password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                id="loginPassword"
                                name="tpass"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        name="clogin"
                        class="btn login-submit-btn w-100"
                    >
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk
                    </button>

                </form>

                <div class="login-divider">
                    <span>Belum memiliki akun?</span>
                </div>

                <a href="register.php" class="login-register-link">
                    Daftar sebagai Mahasiswa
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