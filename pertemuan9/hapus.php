<?php
declare(strict_types=1);
require_once 'koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id && $id > 0) {
    $stmt = $db->prepare("DELETE FROM buku WHERE id_buku = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

header('Location: index.php?status=dihapus');
exit;