<?php
require_once __DIR__ . '/config.php';

/**
 * Koneksi PDO tunggal (singleton).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        $message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
            . '<title>Koneksi Database Gagal</title>'
            . '<style>body{font-family:system-ui,sans-serif;background:#f8fafc;color:#0f172a;'
            . 'display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}'
            . '.box{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:32px;'
            . 'max-width:560px;box-shadow:0 10px 30px rgba(15,23,42,.06)}'
            . 'h1{font-size:20px;margin:0 0 12px;color:#047857}code{background:#f1f5f9;'
            . 'padding:2px 6px;border-radius:6px;font-size:13px}</style></head><body><div class="box">'
            . '<h1>Koneksi database gagal</h1>'
            . '<p>Aplikasi tidak dapat terhubung ke MySQL. Pastikan server MySQL berjalan dan '
            . 'konfigurasi di <code>config/config.php</code> sudah benar.</p>'
            . '<p><small>' . $message . '</small></p></div></body></html>';
        exit;
    }

    return $pdo;
}
