<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Daftar Produk';
$activePage = 'products';

$search   = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['category'] ?? ''));
$status   = trim((string) ($_GET['status'] ?? ''));
$sort     = trim((string) ($_GET['sort'] ?? 'expiry_asc'));

$products = get_products($search, $category, $status, $sort);

$statusOptions = [
    ''        => 'Semua Status',
    'safe'    => 'Aman',
    'soon'    => 'Segera Kedaluwarsa',
    'today'   => 'Kedaluwarsa Hari Ini',
    'expired' => 'Kedaluwarsa',
];

$sortOptions = [
    'expiry_asc'   => 'Kedaluwarsa terdekat',
    'expiry_desc'  => 'Kedaluwarsa terjauh',
    'name_asc'     => 'Nama A-Z',
    'created_desc' => 'Terbaru ditambahkan',
];

$hasFilter = $search !== '' || $category !== '' || $status !== '';

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up space-y-5">

    <!-- Filter -->
    <form method="get" action="products.php" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12">
            <div class="relative xl:col-span-4">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari nama atau merek produk..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:bg-white focus:ring-2 focus:ring-emerald-100">
            </div>

            <div class="xl:col-span-3">
                <select name="category" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Kategori</option>
                    <?php foreach (categories() as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="xl:col-span-2">
                <select name="status" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-2 focus:ring-emerald-100">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="xl:col-span-2">
                <select name="sort" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-2 focus:ring-emerald-100">
                    <?php foreach ($sortOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex gap-2 xl:col-span-1">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700" title="Terapkan filter">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                </button>
                <?php if ($hasFilter || $sort !== 'expiry_asc'): ?>
                    <a href="products.php" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-3 py-2.5 text-slate-500 transition hover:bg-slate-50 hover:text-slate-700" title="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <!-- Tabel produk -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Data Produk</h2>
                <p class="text-xs text-slate-400">Menampilkan <?= count($products) ?> produk<?= $hasFilter ? ' sesuai filter' : '' ?></p>
            </div>
            <a href="product_create.php" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Produk
            </a>
        </div>

        <?php if (!$products): ?>
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <i data-lucide="package-search" class="h-7 w-7"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-700">Tidak ada produk ditemukan</p>
                <p class="mt-1 max-w-sm text-xs text-slate-400">
                    <?= $hasFilter ? 'Coba ubah kata kunci atau reset filter untuk melihat semua produk.' : 'Belum ada produk yang dicatat. Mulai dengan menambahkan produk pertama Anda.' ?>
                </p>
                <div class="mt-4 flex gap-2">
                    <?php if ($hasFilter): ?>
                        <a href="products.php" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset filter</a>
                    <?php endif; ?>
                    <a href="product_create.php" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Tambah Produk</a>
                </div>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-5 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Jumlah</th>
                            <th class="px-4 py-3 font-semibold">Kedaluwarsa</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($products as $row): ?>
                            <?php
                            $productStatus = product_status($row['expiry_date']);
                            $meta = status_meta($productStatus);
                            ?>
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <a href="product_show.php?id=<?= (int) $row['id'] ?>" class="block font-semibold text-slate-800 hover:text-emerald-700">
                                        <?= e($row['name']) ?>
                                    </a>
                                    <span class="text-xs text-slate-400"><?= $row['brand'] ? e($row['brand']) : 'Tanpa merek' ?></span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600"><?= e($row['category']) ?></span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600"><?= (int) $row['quantity'] ?></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-slate-700"><?= e(format_date($row['expiry_date'])) ?></p>
                                    <p class="text-xs text-slate-400"><?= e(days_left_label($row['expiry_date'])) ?></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= e($meta['badge']) ?>">
                                        <span class="h-1.5 w-1.5 rounded-full <?= e($meta['dot']) ?>"></span>
                                        <?= e($meta['label']) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="product_show.php?id=<?= (int) $row['id'] ?>" title="Lihat detail"
                                           class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>
                                        <a href="product_edit.php?id=<?= (int) $row['id'] ?>" title="Edit"
                                           class="rounded-lg p-2 text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-600">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>
                                        <form method="post" action="product_delete.php" data-confirm="Hapus produk &quot;<?= e($row['name']) ?>&quot;? Tindakan ini tidak bisa dibatalkan." class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button type="submit" title="Hapus"
                                                    class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
