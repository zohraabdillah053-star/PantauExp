<?php
/**
 * Partial formulir produk.
 * Variabel yang diharapkan: $data, $errors, $formAction, $submitLabel, $isEdit.
 */
$fieldClass = 'w-full rounded-xl border bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-2';
$okClass    = 'border-slate-200 focus:border-pink-400 focus:ring-pink-100';
$errClass   = 'border-red-300 bg-red-50/50 focus:border-red-400 focus:ring-red-100';
?>
<form method="post" action="<?= e($formAction) ?>" class="space-y-5" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <?php if (!empty($errors)): ?>
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <div>
                <p class="font-semibold">Periksa kembali data Anda</p>
                <ul class="mt-1 list-inside list-disc text-xs">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Produk <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" maxlength="100" required
                   value="<?= e($data['name']) ?>" placeholder="Contoh: Susu UHT Cokelat 1L"
                   class="<?= $fieldClass ?> <?= isset($errors['name']) ? $errClass : $okClass ?>">
            <?php if (isset($errors['name'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['name']) ?></p><?php endif; ?>
        </div>

        <div>
            <label for="brand" class="mb-1.5 block text-sm font-medium text-slate-700">Merek</label>
            <input type="text" id="brand" name="brand" maxlength="100"
                   value="<?= e($data['brand']) ?>" placeholder="Contoh: Ultra Milk"
                   class="<?= $fieldClass ?> <?= isset($errors['brand']) ? $errClass : $okClass ?>">
            <?php if (isset($errors['brand'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['brand']) ?></p><?php endif; ?>
        </div>

        <div>
            <label for="category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori <span class="text-red-500">*</span></label>
            <select id="category" name="category" required
                    class="<?= $fieldClass ?> <?= isset($errors['category']) ? $errClass : $okClass ?>">
                <option value="">Pilih kategori</option>
                <?php foreach (categories() as $cat): ?>
                    <option value="<?= e($cat) ?>" <?= $data['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['category']) ?></p><?php endif; ?>
        </div>

        <div>
            <label for="quantity" class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
            <input type="number" id="quantity" name="quantity" min="1" max="1000000" step="1" required
                   value="<?= e($data['quantity']) ?>" placeholder="1"
                   class="<?= $fieldClass ?> <?= isset($errors['quantity']) ? $errClass : $okClass ?>">
            <?php if (isset($errors['quantity'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['quantity']) ?></p><?php endif; ?>
        </div>

        <div>
            <label for="expiry_date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal Kedaluwarsa <span class="text-red-500">*</span></label>
            <input type="date" id="expiry_date" name="expiry_date" required
                   value="<?= e($data['expiry_date']) ?>"
                   class="<?= $fieldClass ?> <?= isset($errors['expiry_date']) ? $errClass : $okClass ?>">
            <?php if (isset($errors['expiry_date'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['expiry_date']) ?></p><?php endif; ?>
        </div>

        <div class="md:col-span-2">
            <div class="mb-1.5 flex items-center justify-between">
                <label for="notes" class="block text-sm font-medium text-slate-700">Catatan</label>
                <span id="notesCounter" class="text-xs text-slate-400">0/500</span>
            </div>
            <textarea id="notes" name="notes" rows="3" maxlength="500"
                      placeholder="Informasi tambahan, misalnya lokasi penyimpanan..."
                      class="<?= $fieldClass ?> resize-none <?= isset($errors['notes']) ? $errClass : $okClass ?>"><?= e($data['notes']) ?></textarea>
            <?php if (isset($errors['notes'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['notes']) ?></p><?php endif; ?>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a href="<?= $isEdit ? 'product_show.php?id=' . (int) ($productId ?? 0) : 'products.php' ?>"
           class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 sm:w-auto">
            Batal
        </a>
        <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-pink-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-pink-600 sm:w-auto">
            <i data-lucide="<?= $isEdit ? 'save' : 'plus' ?>" class="h-4 w-4"></i>
            <?= e($submitLabel) ?>
        </button>
    </div>
</form>
