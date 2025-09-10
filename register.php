<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
include 'config/koneksi.php';

if (isset($_SESSION['username'])) {
    // Redirect logged in users to index.php
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '' || $password === '' || $password_confirm === '') {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $password_confirm) {
        $error = 'Password dan konfirmasi password tidak cocok.';
    } else {
        // Check username length and chars if needed
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            $error = 'Username harus 3-20 karakter dan hanya boleh mengandung huruf, angka, dan underscore.';
        } else {
            $username_safe = mysqli_real_escape_string($conn, $username);

            // Check if username already exists
            $sql_check = "SELECT id FROM users WHERE username = '$username_safe' LIMIT 1";
            $result_check = mysqli_query($conn, $sql_check);

            if ($result_check && mysqli_num_rows($result_check) > 0) {
                $error = 'Username sudah digunakan, silakan pilih yang lain.';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql_insert = "INSERT INTO users (username, password) VALUES ('$username_safe', '$password_hash')";
                if (mysqli_query($conn, $sql_insert)) {
                    $success = 'Registrasi berhasil! Anda dapat <a href="login.php">login di sini</a>.';
                } else {
                    $error = 'Terjadi kesalahan saat menyimpan data: ' . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registrasi User - Sistem Pakar Penyakit Kejiwaan</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
    <h2>Form Registrasi User Baru</h2>

    <?php if ($error): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php elseif ($success): ?>
        <p style="color: green; font-weight: bold;"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="POST" action="register.php" novalidate>
        <div class="gejala-item" style="flex-direction: column; align-items: flex-start; border: none; padding-bottom: 0; max-width: 300px;">
            <label for="username" class="gejala-nama">Username</label>
            <input type="text" id="username" name="username" required autocomplete="username" autofocus style="padding: 8px 12px; font-size:1rem; border-radius: 8px; border: 1px solid #ccc; width: 100%;">
        </div>

        <div class="gejala-item" style="flex-direction: column; align-items: flex-start; border: none; padding-bottom: 0; max-width: 300px;">
            <label for="password" class="gejala-nama">Password</label>
            <input type="password" id="password" name="password" required autocomplete="new-password" style="padding: 8px 12px; font-size:1rem; border-radius: 8px; border: 1px solid #ccc; width: 100%;">
        </div>

        <div class="gejala-item" style="flex-direction: column; align-items: flex-start; border: none; padding-bottom: 0; max-width: 300px;">
            <label for="password_confirm" class="gejala-nama">Konfirmasi Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password" style="padding: 8px 12px; font-size:1rem; border-radius: 8px; border: 1px solid #ccc; width: 100%;">
        </div>

        <br />
        <input type="submit" value="Registrasi" />
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
</body>
</html>
