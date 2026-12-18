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
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $error = 'Username 3-50 karakter: huruf, angka, atau underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        // Cek username sudah dipakai atau belum
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        $ada = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));

        if ($ada) {
            $error = 'Username sudah dipakai.';
        } else {
            // Password disimpan dalam bentuk hash, bukan teks asli
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($simpan, "ss", $username, $hash);

            if (mysqli_stmt_execute($simpan)) {
                echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location = 'login.php';
                      </script>";
                exit;
            } else {
                $error = 'Gagal registrasi: ' . mysqli_error($koneksi);
            }
        }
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
  <title>Register</title>
  <style>
    body { margin: 40px; background: #f9f9f9; font-family: Arial, sans-serif; }
    .kartu { max-width: 400px; margin: 0 auto; padding: 20px; background: #fff; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .kolom { margin-bottom: 15px; }
    .kolom label { display: block; margin-bottom: 5px; font-weight: bold; }
    .kolom input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
    .tombol-simpan { width: 100%; padding: 10px 16px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    .pesan-error { margin-bottom: 15px; padding: 10px; background: #f8d7da; color: #721c24; border-radius: 4px; font-size: 14px; }
    .bawah { margin-top: 15px; text-align: center; font-size: 14px; }
  </style>
</head>
<body>
  <div class="kartu">
    <h2>Register</h2>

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
      <div class="kolom">
        <label for="konfirmasi">Konfirmasi Password</label>
        <input type="password" id="konfirmasi" name="konfirmasi" required>
      </div>
      <button type="submit" class="tombol-simpan">Daftar</button>
    </form>

    <div class="bawah">Sudah punya akun? <a href="login.php">Login</a></div>
  </div>
</body>
</html>