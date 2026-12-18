<?php
include 'auth.php';
include 'koneksi.php';

$idBuku = (int) ($_GET['id'] ?? 0);

$cari = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($cari, "i", $idBuku);
mysqli_stmt_execute($cari);
$buku = mysqli_fetch_assoc(mysqli_stmt_get_result($cari));

if (!$buku) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edisiBaru = $_POST['edisi'];
    $stokBaru  = (int) $_POST['stok'];

    $ubah = mysqli_prepare(
        $koneksi,
        "UPDATE buku SET edisi = ?, stok = ? WHERE id_buku = ?"
    );
    mysqli_stmt_bind_param($ubah, "sii", $edisiBaru, $stokBaru, $idBuku);

    if (mysqli_stmt_execute($ubah)) {
        echo "<script>
                alert('Data buku berhasil diperbarui!');
                window.location = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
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
  <title>Edit Stok & Edisi Buku</title>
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

    .kolom input[readonly] {
      background: #e9ecef;
      color: #555;
    }

    .tombol-ubah {
      padding: 10px 16px;
      background: #007bff;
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
    <h2>Update Edisi & Stok Buku</h2>

    <form method="post" action="">
      <div class="kolom">
        <label for="judul_buku">Judul Buku</label>
        <input type="text" id="judul_buku" value="<?= aman($buku['judul_buku']) ?>" readonly>
      </div>

      <div class="kolom">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" value="<?= aman($buku['penulis']) ?>" readonly>
      </div>

      <div class="kolom">
        <label for="edisi">Edisi Buku</label>
        <input type="text" id="edisi" name="edisi" value="<?= aman($buku['edisi']) ?>" required>
      </div>

      <div class="kolom">
        <label for="stok">Jumlah Stok</label>
        <input type="number" id="stok" name="stok" value="<?= (int) $buku['stok'] ?>" required>
      </div>

      <button type="submit" class="tombol-ubah">Simpan Perubahan</button>
      <a href="index.php" class="tautan-kembali">Kembali</a>
    </form>
  </div>

</body>
</html>