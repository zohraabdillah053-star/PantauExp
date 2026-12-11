<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Tambah Produk';
$activePage = 'add';

$data = [
    'name'        => '',
    'brand'       => '',
    'category'    => '',
    'quantity'    => '1',
    'expiry_date' => '',
    'notes'       => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
        redirect('product_create.php');
    }

    [$data, $errors] = validate_product($_POST);

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO products (name, brand, category, quantity, expiry_date, notes)
             VALUES (:name, :brand, :category, :quantity, :expiry_date, :notes)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':brand'       => $data['brand'] !== '' ? $data['brand'] : null,
            ':category'    => $data['category'],
            ':quantity'    => (int) $data['quantity'],
            ':expiry_date' => $data['expiry_date'],
            ':notes'       => $data['notes'] !== '' ? $data['notes'] : null,
        ]);

        flash('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
        redirect('products.php');
    }
}

$formAction  = 'product_create.php';
$submitLabel = 'Simpan Produk';
$isEdit      = false;

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up mx-auto max-w-3xl">
    <div class="mb-5 flex items-center gap-2 text-sm text-slate-400">
        <a href="products.php" class="hover:text-emerald-600">Produk</a>
        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
        <span class="font-medium text-slate-600">Tambah Produk</span>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Informasi Produk</h2>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data produk untuk mulai memantau tanggal kedaluwarsanya.</p>
        </div>

        <?php require __DIR__ . '/includes/product_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
