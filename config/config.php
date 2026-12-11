<?php
/**
 * Konfigurasi aplikasi PantauExp.
 * Ubah nilai DB_* sesuai server MySQL Anda.
 */

// Zona waktu aplikasi
date_default_timezone_set('Asia/Makassar');

// Konfigurasi database
define('DB_HOST', getenv('PANTAUEXP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('PANTAUEXP_DB_PORT') ?: '3306');
define('DB_NAME', getenv('PANTAUEXP_DB_NAME') ?: 'pantauexp');
define('DB_USER', getenv('PANTAUEXP_DB_USER') ?: 'root');
define('DB_PASS', getenv('PANTAUEXP_DB_PASS') !== false ? getenv('PANTAUEXP_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Batas hari untuk status "segera kedaluwarsa"
define('SOON_DAYS', 30);

// Nama aplikasi
define('APP_NAME', 'PantauExp');
