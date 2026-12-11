<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Escape output HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect lalu hentikan eksekusi.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Ambil pesan flash dari session.
 */
function flash(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Baca dan hapus pesan flash.
 */
function get_flash(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Token CSRF untuk formulir.
 */
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validasi token CSRF.
 */
function csrf_verify(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return !empty($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Tanggal hari ini (zona Asia/Makassar) dalam format Y-m-d.
 */
function today(): string
{
    return (new DateTimeImmutable('today', new DateTimeZone('Asia/Makassar')))->format('Y-m-d');
}

/**
 * Hitung selisih hari dari hari ini ke tanggal kedaluwarsa.
 * Positif = masih di masa depan, 0 = hari ini, negatif = sudah lewat.
 */
function days_left(string $expiryDate): int
{
    $tz   = new DateTimeZone('Asia/Makassar');
    $now  = new DateTimeImmutable('today', $tz);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate, $tz);

    if (!$date) {
        return 0;
    }

    return (int) $now->diff($date)->format('%r%a');
}

/**
 * Tentukan status produk berdasarkan tanggal kedaluwarsa.
 *
 * Kembalian:
 *  - expired  : tanggal sudah terlewati
 *  - today    : kedaluwarsa hari ini
 *  - soon     : 1-30 hari lagi
 *  - safe     : lebih dari 30 hari
 */
function product_status(string $expiryDate): string
{
    $days = days_left($expiryDate);

    if ($days < 0) {
        return 'expired';
    }
    if ($days === 0) {
        return 'today';
    }
    if ($days <= SOON_DAYS) {
        return 'soon';
    }
    return 'safe';
}

/**
 * Label & kelas warna untuk status.
 */
function status_meta(string $status): array
{
    return match ($status) {
        'expired' => ['label' => 'Kedaluwarsa', 'badge' => 'bg-red-50 text-red-700 ring-red-200', 'dot' => 'bg-red-500'],
        'today'   => ['label' => 'Kedaluwarsa Hari Ini', 'badge' => 'bg-orange-50 text-orange-700 ring-orange-200', 'dot' => 'bg-orange-500'],
        'soon'    => ['label' => 'Segera Kedaluwarsa', 'badge' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
        default   => ['label' => 'Aman', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
    };
}

/**
 * Teks sisa waktu yang mudah dibaca.
 */
function days_left_label(string $expiryDate): string
{
    $days = days_left($expiryDate);

    if ($days < 0) {
        return abs($days) . ' hari lalu';
    }
    if ($days === 0) {
        return 'Hari ini';
    }
    return $days . ' hari lagi';
}

/**
 * Format tanggal Indonesia, contoh: 12 Des 2026.
 */
function format_date(string $date): string
{
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$dt) {
        return $date;
    }
    return $dt->format('j') . ' ' . $bulan[(int) $dt->format('n')] . ' ' . $dt->format('Y');
}

/**
 * Daftar kategori yang tersedia.
 */
function categories(): array
{
    return ['Makanan', 'Minuman', 'Obat-obatan', 'Kosmetik', 'Kebutuhan Rumah Tangga'];
}

/**
 * Ambil semua produk dengan filter opsional.
 */
function get_products(string $search = '', string $category = '', string $status = '', string $sort = 'expiry_asc'): array
{
    $sql    = 'SELECT * FROM products WHERE 1=1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (name LIKE :search OR brand LIKE :search2)';
        $params[':search']  = '%' . $search . '%';
        $params[':search2'] = '%' . $search . '%';
    }

    if ($category !== '' && in_array($category, categories(), true)) {
        $sql .= ' AND category = :category';
        $params[':category'] = $category;
    }

    $orderBy = match ($sort) {
        'expiry_desc' => 'expiry_date DESC, name ASC',
        'name_asc'    => 'name ASC',
        'created_desc' => 'created_at DESC',
        default       => 'expiry_date ASC, name ASC',
    };
    $sql .= ' ORDER BY ' . $orderBy;

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Filter status dihitung di PHP karena bergantung pada tanggal hari ini.
    if ($status !== '' && in_array($status, ['safe', 'soon', 'expired', 'today'], true)) {
        $rows = array_values(array_filter($rows, static function (array $row) use ($status): bool {
            $rowStatus = product_status($row['expiry_date']);
            if ($status === 'expired') {
                return $rowStatus === 'expired' || $rowStatus === 'today';
            }
            return $rowStatus === $status;
        }));
    }

    return $rows;
}

/**
 * Ambil satu produk berdasarkan ID.
 */
function get_product(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Statistik ringkasan dashboard.
 */
function get_stats(): array
{
    $rows = db()->query('SELECT expiry_date FROM products')->fetchAll();

    $stats = ['total' => count($rows), 'safe' => 0, 'soon' => 0, 'expired' => 0, 'today' => 0];
    foreach ($rows as $row) {
        $status = product_status($row['expiry_date']);
        if ($status === 'today') {
            $stats['today']++;
            $stats['expired']++;
        } else {
            $stats[$status]++;
        }
    }
    return $stats;
}

/**
 * Validasi data formulir produk.
 * Mengembalikan [data, errors].
 */
function validate_product(array $input): array
{
    $data = [
        'name'        => trim((string) ($input['name'] ?? '')),
        'brand'       => trim((string) ($input['brand'] ?? '')),
        'category'    => trim((string) ($input['category'] ?? '')),
        'quantity'    => trim((string) ($input['quantity'] ?? '')),
        'expiry_date' => trim((string) ($input['expiry_date'] ?? '')),
        'notes'       => trim((string) ($input['notes'] ?? '')),
    ];

    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Nama produk maksimal 100 karakter.';
    }

    if (mb_strlen($data['brand']) > 100) {
        $errors['brand'] = 'Merek maksimal 100 karakter.';
    }

    if (!in_array($data['category'], categories(), true)) {
        $errors['category'] = 'Kategori tidak valid.';
    }

    if ($data['quantity'] === '') {
        $errors['quantity'] = 'Jumlah wajib diisi.';
    } elseif (!ctype_digit($data['quantity']) || (int) $data['quantity'] < 1 || (int) $data['quantity'] > 1000000) {
        $errors['quantity'] = 'Jumlah harus angka 1 - 1.000.000.';
    }

    if ($data['expiry_date'] === '') {
        $errors['expiry_date'] = 'Tanggal kedaluwarsa wajib diisi.';
    } else {
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data['expiry_date']);
        if (!$dt || $dt->format('Y-m-d') !== $data['expiry_date']) {
            $errors['expiry_date'] = 'Format tanggal tidak valid.';
        } elseif ((int) $dt->format('Y') < 1900 || (int) $dt->format('Y') > 2200) {
            $errors['expiry_date'] = 'Tahun tanggal kedaluwarsa tidak wajar.';
        }
    }

    if (mb_strlen($data['notes']) > 500) {
        $errors['notes'] = 'Catatan maksimal 500 karakter.';
    }

    return [$data, $errors];
}
