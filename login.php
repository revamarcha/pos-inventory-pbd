<?php
session_start();
include 'koneksi.php';
/** @var mysqli $conn */

if (isset($_SESSION['iduser'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "
        SELECT u.*, r.nama_role 
        FROM user u 
        LEFT JOIN role r ON u.idrole = r.idrole 
        WHERE u.username = '$username' AND u.password = '$password'
        LIMIT 1
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        $u = mysqli_fetch_assoc($q);
        $_SESSION['iduser']    = $u['iduser'];
        $_SESSION['username']  = $u['username'];
        $_SESSION['idrole']    = $u['idrole'];
        $_SESSION['nama_role'] = $u['nama_role'] ?? 'User';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - POS Inventory</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #2c3e50;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 35px 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }
        .login-box h2 { margin: 0 0 8px; color: #2c3e50; text-align: center; }
        .login-box p { margin: 0 0 22px; color: #7f8c8d; font-size: 14px; text-align: center; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #34495e; font-size: 14px; }
        .form-group input {
            width: 100%; padding: 10px 12px; border: 1px solid #bdc3c7;
            border-radius: 6px; box-sizing: border-box; font-size: 14px;
        }
        button {
            width: 100%; padding: 11px; background: #2980b9; color: #fff;
            border: none; border-radius: 6px; font-size: 15px; font-weight: bold;
            cursor: pointer; margin-top: 5px;
        }
        button:hover { background: #1f6391; }
        .error-msg {
            background: #fdedec; color: #c0392b; border-left: 4px solid #e74c3c;
            padding: 10px 12px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>POS-INVENTORY</h2>
        <p>Silakan masuk menggunakan akun Anda</p>

        <?php if (!empty($error)): ?>
            <div class="error-msg"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login">Masuk (Login)</button>
        </form>
    </div>
</body>
</html>