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

$pageTitle  = 'Detail Produk';
$activePage = 'products';

$status = product_status($product['expiry_date']);
$meta   = status_meta($status);
$days   = days_left($product['expiry_date']);

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up mx-auto max-w-4xl space-y-5">
    <div class="flex items-center gap-2 text-sm text-slate-400">
        <a href="products.php" class="hover:text-pink-500">Produk</a>
        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
        <span class="truncate font-medium text-slate-600"><?= e($product['name']) ?></span>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-7">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-pink-50 text-pink-500 sm:h-14 sm:w-14">
                    <i data-lucide="package" class="h-6 w-6 sm:h-7 sm:w-7"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="text-xl font-bold text-slate-900"><?= e($product['name']) ?></h2>
                    <p class="mt-0.5 text-sm text-slate-500"><?= $product['brand'] ? e($product['brand']) : 'Tanpa merek' ?></p>
                    <span class="mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= e($meta['badge']) ?>">
                        <span class="h-1.5 w-1.5 rounded-full <?= e($meta['dot']) ?>"></span>
                        <?= e($meta['label']) ?>
                    </span>
                </div>
            </div>

            <div class="flex w-full gap-2 sm:w-auto sm:shrink-0">
                <a href="product_edit.php?id=<?= (int) $product['id'] ?>"
                   class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 sm:flex-none">
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                    Edit
                </a>
                <form method="post" action="product_delete.php" class="flex-1 sm:flex-none"
                      data-confirm="Hapus produk &quot;<?= e($product['name']) ?>&quot;? Tindakan ini tidak bisa dibatalkan.">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 px-3.5 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Sorotan sisa waktu -->
        <div class="grid grid-cols-1 gap-px bg-slate-100 sm:grid-cols-3">
            <div class="bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Tanggal Kedaluwarsa</p>
                <p class="mt-1 text-lg font-semibold text-slate-900"><?= e(format_date($product['expiry_date'])) ?></p>
            </div>
            <div class="bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Sisa Waktu</p>
                <p class="mt-1 text-lg font-semibold <?= $days < 0 ? 'text-red-600' : ($days <= SOON_DAYS ? 'text-amber-600' : 'text-pink-500') ?>">
                    <?= e(days_left_label($product['expiry_date'])) ?>
                </p>
            </div>
            <div class="bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jumlah</p>
                <p class="mt-1 text-lg font-semibold text-slate-900"><?= (int) $product['quantity'] ?> unit</p>
            </div>
        </div>

        <dl class="divide-y divide-slate-100">
            <div class="flex flex-col gap-0.5 px-4 py-4 sm:flex-row sm:items-start sm:gap-4 sm:px-7">
                <dt class="shrink-0 text-xs uppercase tracking-wide text-slate-400 sm:w-40 sm:text-sm sm:normal-case sm:tracking-normal sm:text-slate-500">Kategori</dt>
                <dd class="text-sm font-medium text-slate-800"><?= e($product['category']) ?></dd>
            </div>
            <div class="flex flex-col gap-0.5 px-4 py-4 sm:flex-row sm:items-start sm:gap-4 sm:px-7">
                <dt class="shrink-0 text-xs uppercase tracking-wide text-slate-400 sm:w-40 sm:text-sm sm:normal-case sm:tracking-normal sm:text-slate-500">Merek</dt>
                <dd class="text-sm font-medium text-slate-800"><?= $product['brand'] ? e($product['brand']) : '—' ?></dd>
            </div>
            <div class="flex flex-col gap-0.5 px-4 py-4 sm:flex-row sm:items-start sm:gap-4 sm:px-7">
                <dt class="shrink-0 text-xs uppercase tracking-wide text-slate-400 sm:w-40 sm:text-sm sm:normal-case sm:tracking-normal sm:text-slate-500">Catatan</dt>
                <dd class="text-sm text-slate-700"><?= $product['notes'] ? nl2br(e($product['notes'])) : '—' ?></dd>
            </div>
            <div class="flex flex-col gap-0.5 px-4 py-4 sm:flex-row sm:items-start sm:gap-4 sm:px-7">
                <dt class="shrink-0 text-xs uppercase tracking-wide text-slate-400 sm:w-40 sm:text-sm sm:normal-case sm:tracking-normal sm:text-slate-500">Ditambahkan</dt>
                <dd class="text-sm text-slate-700"><?= e(date('d M Y H:i', strtotime($product['created_at']))) ?> WITA</dd>
            </div>
            <div class="flex flex-col gap-0.5 px-4 py-4 sm:flex-row sm:items-start sm:gap-4 sm:px-7">
                <dt class="shrink-0 text-xs uppercase tracking-wide text-slate-400 sm:w-40 sm:text-sm sm:normal-case sm:tracking-normal sm:text-slate-500">Terakhir diperbarui</dt>
                <dd class="text-sm text-slate-700"><?= e(date('d M Y H:i', strtotime($product['updated_at']))) ?> WITA</dd>
            </div>
        </dl>
    </div>

    <a href="products.php" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-pink-500">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Kembali ke daftar produk
    </a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
