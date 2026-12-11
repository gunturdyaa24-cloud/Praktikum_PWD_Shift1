<?php
declare(strict_types=1);
require_once 'koneksi.php';

$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judulBuku = trim($_POST['judul_buku'] ?? '');
    $penulis   = trim($_POST['penulis'] ?? '');
    $edisi     = trim($_POST['edisi'] ?? '');
    $stok      = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

    if ($judulBuku === '' || $penulis === '' || $edisi === '' || $stok === false || $stok < 0) {
        $pesanError = 'Pastikan semua kolom terisi dengan benar dan stok tidak bernilai negatif.';
    } else {
        $stmt = $db->prepare("INSERT INTO buku (judul_buku, penulis, edisi, stok) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $judulBuku, $penulis, $edisi, $stok);
        $stmt->execute();

        header('Location: index.php?status=ditambah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Input Buku Baru</title>
  <style>
    :root {
      --bg: #f1f5f9;
      --kartu: #ffffff;
      --teks: #0f172a;
      --redup: #64748b;
      --garis: #cbd5e1;
      --utama: #4f46e5;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px 16px;
      background: var(--bg);
      color: var(--teks);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    .kotak-form {
      width: 100%;
      max-width: 540px;
      background: var(--kartu);
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }

    .judul-form {
      border-left: 4px solid var(--utama);
      padding-left: 12px;
      margin-bottom: 22px;
    }

    .judul-form h2 {
      margin: 0;
      font-size: 1.3rem;
    }

    .judul-form p {
      margin: 4px 0 0;
      font-size: 0.85rem;
      color: var(--redup);
    }

    .baris-ganda {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 520px) {
      .baris-ganda { grid-template-columns: 1fr; }
    }

    .grup {
      margin-bottom: 16px;
    }

    label {
      display: block;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 6px;
    }

    input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid var(--garis);
      border-radius: 8px;
      font-size: 0.92rem;
    }

    input:focus {
      outline: none;
      border-color: var(--utama);
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .alert {
      background: #fee2e2;
      color: #991b1b;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.85rem;
      margin-bottom: 16px;
    }

    .tindakan {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }

    .batal {
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      color: var(--redup);
      background: #f1f5f9;
      font-size: 0.88rem;
      font-weight: 600;
    }

    .simpan {
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      background: var(--utama);
      color: #fff;
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
    }

    .simpan:hover {
      background: #4338ca;
    }
  </style>
</head>
<body>
  <div class="kotak-form">
    <div class="judul-form">
      <h2>Tambah Buku Baru</h2>
      <p>Masukkan detail buku ke dalam database perpustakaan</p>
    </div>

    <?php if ($pesanError !== ''): ?>
      <div class="alert"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="grup">
        <label for="judul_buku">Judul Buku</label>
        <input type="text" id="judul_buku" name="judul_buku" required>
      </div>

      <div class="grup">
        <label for="penulis">Nama Penulis</label>
        <input type="text" id="penulis" name="penulis" required>
      </div>

      <div class="baris-ganda">
        <div class="grup">
          <label for="edisi">Edisi</label>
          <input type="text" id="edisi" name="edisi" placeholder="Contoh: Cetakan ke-2" required>
        </div>

        <div class="grup">
          <label for="stok">Stok Awal</label>
          <input type="number" id="stok" name="stok" min="0" value="1" required>
        </div>
      </div>

      <div class="tindakan">
        <a href="index.php" class="batal">Batal</a>
        <button type="submit" class="simpan">Simpan Koleksi</button>
      </div>
    </form>
  </div>
</body>
</html>