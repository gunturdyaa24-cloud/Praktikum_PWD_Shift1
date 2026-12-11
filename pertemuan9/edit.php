<?php
declare(strict_types=1);
require_once 'koneksi.php';

function esc(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

$stmtAmbil = $db->prepare("SELECT id_buku, judul_buku, penulis, edisi, stok FROM buku WHERE id_buku = ?");
$stmtAmbil->bind_param('i', $id);
$stmtAmbil->execute();
$dataBuku = $stmtAmbil->get_result()->fetch_assoc();

if (!$dataBuku) {
    header('Location: index.php');
    exit;
}

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edisiBaru = trim($_POST['edisi'] ?? '');
    $stokBaru  = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

    if ($edisiBaru === '' || $stokBaru === false || $stokBaru < 0) {
        $errorMsg = 'Edisi tidak boleh kosong dan stok harus berupa angka >= 0.';
    } else {
        $stmtUpdate = $db->prepare("UPDATE buku SET edisi = ?, stok = ? WHERE id_buku = ?");
        $stmtUpdate->bind_param('sii', $edisiBaru, $stokBaru, $id);
        $stmtUpdate->execute();

        header('Location: index.php?status=diperbarui');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perbarui Edisi & Stok</title>
  <style>
    :root {
      --bg: #f1f5f9;
      --kartu: #ffffff;
      --teks: #0f172a;
      --redup: #64748b;
      --garis: #cbd5e1;
      --aksen: #0d9488;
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

    .kotak-edit {
      width: 100%;
      max-width: 480px;
      background: var(--kartu);
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }

    .kotak-edit h2 {
      margin: 0 0 16px;
      font-size: 1.25rem;
    }

    .info-buku {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 12px 14px;
      margin-bottom: 20px;
    }

    .info-buku strong {
      display: block;
      font-size: 1rem;
    }

    .info-buku span {
      font-size: 0.85rem;
      color: var(--redup);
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
      border-color: var(--aksen);
      box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }

    .error {
      background: #fee2e2;
      color: #991b1b;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.85rem;
      margin-bottom: 16px;
    }

    .baris-tombol {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 22px;
    }

    .kembali {
      color: var(--redup);
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
    }

    .btn-simpan {
      background: var(--aksen);
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-simpan:hover {
      background: #0f766e;
    }
  </style>
</head>
<body>
  <div class="kotak-edit">
    <h2>Edit Edisi & Stok</h2>

    <div class="info-buku">
      <strong><?= esc($dataBuku['judul_buku']) ?></strong>
      <span>Penulis: <?= esc($dataBuku['penulis']) ?></span>
    </div>

    <?php if ($errorMsg !== ''): ?>
      <div class="error"><?= esc($errorMsg) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="grup">
        <label for="edisi">Edisi Buku</label>
        <input type="text" id="edisi" name="edisi" value="<?= esc($dataBuku['edisi']) ?>" required>
      </div>

      <div class="grup">
        <label for="stok">Jumlah Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= (int) $dataBuku['stok'] ?>" required>
      </div>

      <div class="baris-tombol">
        <a href="index.php" class="kembali">&larr; Kembali ke Daftar</a>
        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</body>
</html>