<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

$stats = get_stats();

// Produk yang perlu perhatian: kedaluwarsa hari ini, segera, dan sudah lewat.
$attention = get_products('', '', '', 'expiry_asc');
$attention = array_values(array_filter($attention, static function (array $row): bool {
    return in_array(product_status($row['expiry_date']), ['expired', 'today', 'soon'], true);
}));
$attention = array_slice($attention, 0, 6);

$cards = [
    [
        'label' => 'Total Produk',
        'value' => $stats['total'],
        'icon'  => 'package',
        'tone'  => 'bg-slate-100 text-slate-600',
        'href'  => 'products.php',
        'hint'  => 'Semua produk terdaftar',
    ],
    [
        'label' => 'Produk Aman',
        'value' => $stats['safe'],
        'icon'  => 'shield-check',
        'tone'  => 'bg-pink-100 text-pink-600',
        'href'  => 'products.php?status=safe',
        'hint'  => 'Lebih dari 30 hari',
    ],
    [
        'label' => 'Segera Kedaluwarsa',
        'value' => $stats['soon'],
        'icon'  => 'alarm-clock',
        'tone'  => 'bg-amber-100 text-amber-700',
        'href'  => 'products.php?status=soon',
        'hint'  => '0 - 30 hari lagi',
    ],
    [
        'label' => 'Kedaluwarsa',
        'value' => $stats['expired'],
        'icon'  => 'circle-alert',
        'tone'  => 'bg-red-100 text-red-700',
        'href'  => 'products.php?status=expired',
        'hint'  => $stats['today'] > 0 ? $stats['today'] . ' kedaluwarsa hari ini' : 'Sudah terlewati',
    ],
];

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up space-y-6">

    <!-- Sambutan -->
    <section class="overflow-hidden rounded-2xl border border-pink-100 bg-gradient-to-r from-pink-500 to-pink-600 p-5 text-white shadow-sm sm:px-8 sm:py-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-pink-100">Selamat datang kembali</p>
                <h2 class="mt-1 text-xl font-bold sm:text-2xl">Pantau kedaluwarsa produk Anda</h2>
                <p class="mt-1 max-w-xl text-sm text-pink-50">
                    Catat makanan, minuman, obat, kosmetik, dan kebutuhan rumah tangga dalam satu tempat.
                    Status produk diperbarui otomatis setiap hari.
                </p>
            </div>
            <a href="product_create.php"
               class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-pink-600 shadow-sm transition hover:bg-pink-50 sm:w-auto">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Produk
            </a>
        </div>
    </section>

    <!-- Kartu statistik -->
    <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <?php foreach ($cards as $card): ?>
            <a href="<?= e($card['href']) ?>"
               class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-pink-200 hover:shadow-md sm:p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium leading-snug text-slate-500 sm:text-sm"><?= e($card['label']) ?></p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"><?= (int) $card['value'] ?></p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11 <?= e($card['tone']) ?>">
                        <i data-lucide="<?= e($card['icon']) ?>" class="h-4 w-4 sm:h-5 sm:w-5"></i>
                    </span>
                </div>
                <p class="mt-3 flex items-center gap-1 text-xs text-slate-400">
                    <?= e($card['hint']) ?>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5"></i>
                </p>
            </a>
        <?php endforeach; ?>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <!-- Produk perlu perhatian -->
        <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Perlu Perhatian</h3>
                    <p class="text-xs text-slate-400">Produk yang kedaluwarsa atau hampir kedaluwarsa</p>
                </div>
                <a href="products.php" class="text-sm font-semibold text-pink-500 hover:text-pink-600">Lihat semua</a>
            </div>

            <?php if (!$attention): ?>
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-pink-50 text-pink-500">
                        <i data-lucide="party-popper" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-700">Semua produk aman</p>
                    <p class="mt-1 text-xs text-slate-400">Tidak ada produk yang mendekati kedaluwarsa.</p>
                </div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($attention as $row): ?>
                        <?php
                        $status = product_status($row['expiry_date']);
                        $meta   = status_meta($status);
                        ?>
                        <li class="flex items-center gap-3 px-4 py-3.5 sm:gap-4 sm:px-5">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full <?= e($meta['dot']) ?>"></span>
                            <div class="min-w-0 flex-1">
                                <a href="product_show.php?id=<?= (int) $row['id'] ?>" class="block truncate text-sm font-semibold text-slate-800 hover:text-pink-600">
                                    <?= e($row['name']) ?>
                                </a>
                                <p class="truncate text-xs text-slate-400">
                                    <?= e($row['category']) ?><?= $row['brand'] ? ' · ' . e($row['brand']) : '' ?>
                                </p>
                            </div>
                            <div class="hidden text-right text-xs text-slate-500 sm:block">
                                <?= e(format_date($row['expiry_date'])) ?>
                                <p class="text-slate-400"><?= e(days_left_label($row['expiry_date'])) ?></p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= e($meta['badge']) ?>">
                                <?= e($meta['label']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <!-- Ringkasan status -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900">Ringkasan Status</h3>
            <p class="text-xs text-slate-400">Distribusi produk berdasarkan kondisi</p>

            <?php
            $total = max(1, $stats['total']);
            $bars = [
                ['label' => 'Aman', 'value' => $stats['safe'], 'class' => 'bg-pink-500'],
                ['label' => 'Segera Kedaluwarsa', 'value' => $stats['soon'], 'class' => 'bg-amber-500'],
                ['label' => 'Kedaluwarsa', 'value' => $stats['expired'], 'class' => 'bg-red-500'],
            ];
            ?>
            <div class="mt-5 space-y-4">
                <?php foreach ($bars as $bar): ?>
                    <?php $pct = (int) round($bar['value'] / $total * 100); ?>
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-600"><?= e($bar['label']) ?></span>
                            <span class="text-slate-500"><?= (int) $bar['value'] ?> <span class="text-slate-400">(<?= $pct ?>%)</span></span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full <?= e($bar['class']) ?>" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-6 rounded-xl bg-slate-50 p-4">
                <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <i data-lucide="info" class="h-4 w-4 text-pink-500"></i>
                    Aturan Status
                </div>
                <ul class="mt-2 space-y-1.5 text-xs text-slate-500">
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-pink-500"></span>Aman: lebih dari 30 hari</li>
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Segera: 0 - 30 hari</li>
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>Hari ini: label khusus</li>
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Kedaluwarsa: sudah lewat</li>
                </ul>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
