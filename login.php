<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
include 'config/koneksi.php';

// Redirect jika sudah login
if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Sistem Pakar Penyakit Kejiwaan</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
    <h2>Login ke Sistem Pakar Penyakit Kejiwaan</h2>

    <?php if ($error): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
        <div class="gejala-item" style="flex-direction: column; align-items: flex-start; border: none; padding-bottom: 0; max-width: 320px;">
            <label for="username" class="gejala-nama">Username</label>
            <input type="text" id="username" name="username" required autocomplete="username" autofocus style="padding: 8px 12px; font-size:1rem; border-radius: 8px; border: 1px solid #ccc; width: 100%;">
        </div>

        <div class="gejala-item" style="flex-direction: column; align-items: flex-start; border: none; padding-bottom: 0; max-width: 320px;">
            <label for="password" class="gejala-nama">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" style="padding: 8px 12px; font-size:1rem; border-radius: 8px; border: 1px solid #ccc; width: 100%;">
        </div>

        <br />
        <input type="submit" value="Login" />
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
</body>
</html>
