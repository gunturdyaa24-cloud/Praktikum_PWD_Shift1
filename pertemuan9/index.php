<?php
declare(strict_types=1);
require_once 'koneksi.php';

function bersihkan(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT id_buku, judul_buku, penulis, edisi, stok FROM buku ORDER BY id_buku DESC";
$result = $db->query($sql);
$koleksi = $result->fetch_all(MYSQLI_ASSOC);

$totalJudul = count($koleksi);
$totalUnit  = array_sum(array_column($koleksi, 'stok'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Buku — Perpustakaan</title>
  <style>
    :root {
      --bg: #f1f5f9;
      --permukaan: #ffffff;
      --teks: #0f172a;
      --redup: #64748b;
      --garis: #e2e8f0;
      --utama: #4f46e5;
      --utama-gelap: #4338ca;
      --sukses-bg: #dcfce7;
      --sukses-teks: #166534;
      --bahaya-bg: #fee2e2;
      --bahaya-teks: #991b1b;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 32px 16px;
      background: var(--bg);
      color: var(--teks);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    .wadah {
      max-width: 960px;
      margin: 0 auto;
    }

    .kepala {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 20px;
    }

    .kepala h1 {
      margin: 0;
      font-size: 1.5rem;
      letter-spacing: -0.02em;
    }

    .kepala p {
      margin: 4px 0 0;
      color: var(--redup);
      font-size: 0.9rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 15px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      text-decoration: none;
      transition: 0.15s ease;
    }

    .btn-utama {
      background: var(--utama);
      color: #fff;
    }

    .btn-utama:hover {
      background: var(--utama-gelap);
    }

    .btn-edit {
      background: #eef2ff;
      color: var(--utama);
      padding: 6px 11px;
      font-size: 0.8rem;
    }

    .btn-edit:hover {
      background: #e0e7ff;
    }

    .btn-hapus {
      background: var(--bahaya-bg);
      color: var(--bahaya-teks);
      padding: 6px 11px;
      font-size: 0.8rem;
    }

    .btn-hapus:hover {
      background: #fecaca;
    }

    .ringkasan {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
      margin-bottom: 20px;
    }

    .stat {
      background: var(--permukaan);
      border: 1px solid var(--garis);
      border-radius: 10px;
      padding: 14px 18px;
    }

    .stat span {
      display: block;
      font-size: 0.78rem;
      color: var(--redup);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .stat strong {
      font-size: 1.35rem;
      margin-top: 4px;
      display: block;
    }

    .panel-tabel {
      background: var(--permukaan);
      border: 1px solid var(--garis);
      border-radius: 12px;
      overflow-x: auto;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 680px;
    }

    th {
      background: #f8fafc;
      color: var(--redup);
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      text-align: left;
      padding: 13px 16px;
      border-bottom: 1px solid var(--garis);
    }

    td {
      padding: 13px 16px;
      border-bottom: 1px solid var(--garis);
      font-size: 0.92rem;
      vertical-align: middle;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr:hover {
      background: #fafbff;
    }

    .lencana {
      display: inline-block;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .lencana-ada {
      background: var(--sukses-bg);
      color: var(--sukses-teks);
    }

    .lencana-habis {
      background: var(--bahaya-bg);
      color: var(--bahaya-teks);
    }

    .aksi {
      display: flex;
      gap: 6px;
    }

    .kosong {
      text-align: center;
      padding: 36px 16px;
      color: var(--redup);
    }
  </style>
</head>
<body>
  <div class="wadah">
    <div class="kepala">
      <div>
        <h1>Manajemen Koleksi Buku</h1>
        <p>Kelola data judul, edisi, dan ketersediaan stok perpustakaan</p>
      </div>
      <a href="tambah.php" class="btn btn-utama">+ Input Buku</a>
    </div>

    <div class="ringkasan">
      <div class="stat">
        <span>Total Judul</span>
        <strong><?= $totalJudul ?></strong>
      </div>
      <div class="stat">
        <span>Total Eksemplar</span>
        <strong><?= $totalUnit ?></strong>
      </div>
    </div>

    <div class="panel-tabel">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Informasi Buku</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($koleksi)): ?>
            <tr>
              <td colspan="5" class="kosong">Belum ada data buku tersimpan.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($koleksi as $i => $item): ?>
              <?php $stok = (int) $item['stok']; ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td>
                  <strong><?= bersihkan($item['judul_buku']) ?></strong><br>
                  <small style="color: var(--redup);"><?= bersihkan($item['penulis']) ?></small>
                </td>
                <td><?= bersihkan($item['edisi']) ?></td>
                <td>
                  <span class="lencana <?= $stok > 0 ? 'lencana-ada' : 'lencana-habis' ?>">
                    <?= $stok > 0 ? $stok . ' tersedia' : 'Habis' ?>
                  </span>
                </td>
                <td>
                  <div class="aksi">
                    <a href="edit.php?id=<?= (int) $item['id_buku'] ?>" class="btn btn-edit">Ubah</a>
                    <a href="hapus.php?id=<?= (int) $item['id_buku'] ?>"
                       class="btn btn-hapus"
                       onclick="return confirm('Hapus buku \'<?= addslashes(bersihkan($item['judul_buku'])) ?>\'?')">
                      Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>