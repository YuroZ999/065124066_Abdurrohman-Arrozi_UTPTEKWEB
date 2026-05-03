<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('ID produk tidak valid.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php?msg=' . urlencode('Produk tidak ditemukan.') . '&type=error');
    exit;
}

try {
    $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $del->execute([$id]);

    header('Location: index.php?msg=' . urlencode('Produk "' . $product['name'] . '" berhasil dihapus.') . '&type=success');
} catch (PDOException $e) {
    header('Location: index.php?msg=' . urlencode('Gagal menghapus: ' . $e->getMessage()) . '&type=error');
}

exit;