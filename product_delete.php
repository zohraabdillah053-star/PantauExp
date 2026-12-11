<?php
require_once __DIR__ . '/includes/functions.php';

// Hapus hanya boleh lewat POST dengan token CSRF yang valid.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash('error', 'Permintaan tidak valid.');
    redirect('products.php');
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
    redirect('products.php');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    flash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$product = get_product((int) $id);
if (!$product) {
    flash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$stmt = db()->prepare('DELETE FROM products WHERE id = :id');
$stmt->execute([':id' => (int) $id]);

flash('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
redirect('products.php');
