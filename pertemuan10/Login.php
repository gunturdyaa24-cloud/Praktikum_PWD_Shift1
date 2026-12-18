<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $cari = mysqli_prepare($koneksi, "SELECT id_user, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cari, "s", $username);
    mysqli_stmt_execute($cari);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($cari));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['id_user']  = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

function aman($teks)
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    body { margin: 40px; background: #f9f9f9; font-family: Arial, sans-serif; }
    .kartu { max-width: 400px; margin: 0 auto; padding: 20px; background: #fff; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .kolom { margin-bottom: 15px; }
    .kolom label { display: block; margin-bottom: 5px; font-weight: bold; }
    .kolom input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
    .tombol-login { width: 100%; padding: 10px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    .pesan-error { margin-bottom: 15px; padding: 10px; background: #f8d7da; color: #721c24; border-radius: 4px; font-size: 14px; }
    .bawah { margin-top: 15px; text-align: center; font-size: 14px; }
  </style>
</head>
<body>
  <div class="kartu">
    <h2>Login</h2>

    <?php if ($error) : ?>
      <div class="pesan-error"><?= aman($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="kolom">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= aman($username) ?>" required>
      </div>
      <div class="kolom">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="tombol-login">Masuk</button>
    </form>

    <div class="bawah">Belum punya akun? <a href="register.php">Register</a></div>
  </div>
</body>
</html>