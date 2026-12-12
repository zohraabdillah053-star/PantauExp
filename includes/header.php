<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = $pageTitle ?? APP_NAME;
$activePage = $activePage ?? 'dashboard';
$flash      = get_flash();

$navItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => 'index.php'],
    ['key' => 'products',  'label' => 'Produk',    'icon' => 'package',          'href' => 'products.php'],
    ['key' => 'add',       'label' => 'Tambah Produk', 'icon' => 'plus-circle',  'href' => 'product_create.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%23ec4899'/><path d='M28 52l14 14 30-30' stroke='white' stroke-width='10' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>">
    <script src="assets/vendor/tailwind.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<div class="min-h-screen lg:flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-pink-500 text-white shadow-sm">
                <i data-lucide="scan-barcode" class="h-5 w-5"></i>
            </span>
            <div>
                <p class="text-base font-bold leading-tight text-slate-900"><?= e(APP_NAME) ?></p>
                <p class="text-[11px] font-medium text-slate-400">Pemantau Kedaluwarsa</p>
            </div>
            <button id="sidebarClose" type="button" class="ml-auto rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 lg:hidden" aria-label="Tutup menu">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>
            <?php foreach ($navItems as $item): ?>
                <?php $isActive = $activePage === $item['key']; ?>
                <a href="<?= e($item['href']) ?>"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                          <?= $isActive
                                ? 'bg-pink-50 text-pink-600'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>">
                    <i data-lucide="<?= e($item['icon']) ?>" class="h-[18px] w-[18px] <?= $isActive ? 'text-pink-500' : 'text-slate-400' ?>"></i>
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mt-auto shrink-0 p-4">
            <div class="rounded-2xl bg-gradient-to-br from-pink-500 to-pink-600 p-4 text-white">
                <div class="flex items-center gap-2">
                    <i data-lucide="clock" class="h-4 w-4"></i>
                    <p class="text-xs font-semibold">Zona Waktu</p>
                </div>
                <p class="mt-1 text-sm font-medium">Asia/Makassar (WITA)</p>
                <p class="mt-0.5 text-xs text-pink-100"><?= e(format_date(today())) ?></p>
            </div>
        </div>
    </aside>

    <div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>

    <!-- Main -->
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur lg:px-8">
            <button id="sidebarToggle" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div class="min-w-0">
                <h1 class="truncate text-lg font-semibold text-slate-900"><?= e($pageTitle) ?></h1>
            </div>
            <div class="ml-auto flex items-center gap-2">
                <a href="product_create.php" class="inline-flex items-center gap-2 rounded-xl bg-pink-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-pink-600">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Tambah Produk</span>
                </a>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 lg:px-8">
            <?php if ($flash): ?>
                <div id="flashMessage"
                     class="mb-5 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm
                            <?= $flash['type'] === 'error'
                                ? 'border-red-200 bg-red-50 text-red-700'
                                : 'border-pink-200 bg-pink-50 text-pink-600' ?>">
                    <i data-lucide="<?= $flash['type'] === 'error' ? 'alert-circle' : 'check-circle-2' ?>" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <span class="flex-1"><?= e($flash['message']) ?></span>
                    <button type="button" onclick="document.getElementById('flashMessage').remove()" class="text-current/60 hover:text-current" aria-label="Tutup">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
            <?php endif; ?>
