<?php
include 'auth.php';
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $edisi   = $_POST['edisi'];
    $stok    = (int) $_POST['stok'];

    $perintah = mysqli_prepare(
        $koneksi,
        "INSERT INTO buku (judul_buku, penulis, edisi, stok) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($perintah, "sssi", $judul, $penulis, $edisi, $stok);

    if (mysqli_stmt_execute($perintah)) {
        echo "<script>
                alert('Buku berhasil ditambahkan!');
                window.location = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>tambah</title>
  <style>
    body {
      margin: 40px;
      background: #f9f9f9;
      font-family: Arial, sans-serif;
    }

    .kartu {
      max-width: 500px;
      margin: 0 auto;
      padding: 20px;
      background: #fff;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .kolom {
      margin-bottom: 15px;
    }

    .kolom label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .kolom input {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .tombol-simpan {
      padding: 10px 16px;
      background: #28a745;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .tautan-kembali {
      margin-left: 10px;
      color: #555;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="kartu">
    <h2>Tambah Buku Baru</h2>

    <form method="post" action="">
      <div class="kolom">
        <label for="judul_buku">Judul Buku</label>
        <input type="text" id="judul_buku" name="judul_buku" required>
      </div>

      <div class="kolom">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" required>
      </div>

      <div class="kolom">
        <label for="edisi">Edisi</label>
        <input type="text" id="edisi" name="edisi" required>
      </div>

      <div class="kolom">
        <label for="stok">Jumlah Stok</label>
        <input type="number" id="stok" name="stok" required>
      </div>

      <button type="submit" class="tombol-simpan">Simpan Buku</button>
      <a href="index.php" class="tautan-kembali">Kembali</a>
    </form>
  </div>

</body>
</html>