<?php
include 'auth.php';
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$idBuku = (int) $_GET['id'];

$perintah = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($perintah, "i", $idBuku);

if (mysqli_stmt_execute($perintah)) {
    echo "<script>
            alert('Buku berhasil dihapus!');
            window.location = 'index.php';
          </script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}