<?php
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$product = get_product((int) $id);
if (!$product) {
    flash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$pageTitle  = 'Edit Produk';
$activePage = 'products';
$productId  = (int) $product['id'];

$data = [
    'name'        => $product['name'],
    'brand'       => $product['brand'] ?? '',
    'category'    => $product['category'],
    'quantity'    => (string) $product['quantity'],
    'expiry_date' => $product['expiry_date'],
    'notes'       => $product['notes'] ?? '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
        redirect('product_edit.php?id=' . $productId);
    }

    [$data, $errors] = validate_product($_POST);

    if (!$errors) {
        $stmt = db()->prepare(
            'UPDATE products
             SET name = :name, brand = :brand, category = :category,
                 quantity = :quantity, expiry_date = :expiry_date, notes = :notes
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':brand'       => $data['brand'] !== '' ? $data['brand'] : null,
            ':category'    => $data['category'],
            ':quantity'    => (int) $data['quantity'],
            ':expiry_date' => $data['expiry_date'],
            ':notes'       => $data['notes'] !== '' ? $data['notes'] : null,
            ':id'          => $productId,
        ]);

        flash('success', 'Produk "' . $data['name'] . '" berhasil diperbarui.');
        redirect('product_show.php?id=' . $productId);
    }
}

$formAction  = 'product_edit.php?id=' . $productId;
$submitLabel = 'Simpan Perubahan';
$isEdit      = true;

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up mx-auto max-w-3xl">
    <div class="mb-5 flex items-center gap-2 text-sm text-slate-400">
        <a href="products.php" class="hover:text-emerald-600">Produk</a>
        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
        <a href="product_show.php?id=<?= $productId ?>" class="truncate hover:text-emerald-600"><?= e($product['name']) ?></a>
        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
        <span class="font-medium text-slate-600">Edit</span>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Edit Informasi Produk</h2>
            <p class="mt-1 text-sm text-slate-500">Perbarui data produk lalu simpan perubahan.</p>
        </div>

        <?php require __DIR__ . '/includes/product_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
