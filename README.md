# PantauExp — Sistem Pemantauan Kedaluwarsa Produk

Aplikasi web untuk mencatat dan memantau tanggal kedaluwarsa produk sehari-hari: makanan, minuman, obat-obatan, kosmetik, dan kebutuhan rumah tangga. Status setiap produk dihitung otomatis setiap hari, sehingga Anda tahu produk mana yang masih aman, hampir kedaluwarsa, atau sudah lewat.

Dibangun dengan **PHP Native 8+**, **MySQL**, **PDO (prepared statements)**, **Tailwind CSS**, dan **Lucide Icons**. Tidak memerlukan login — aplikasi langsung bisa dipakai.

---

## Fitur

- **Dashboard statistik** — total produk, produk aman, segera kedaluwarsa, dan kedaluwarsa, lengkap dengan ringkasan distribusi status dan daftar "Perlu Perhatian".
- **CRUD produk lengkap** — tambah, lihat detail, edit, dan hapus produk.
- **Pemantauan otomatis** — status dihitung dari tanggal kedaluwarsa terhadap tanggal hari ini (zona Asia/Makassar), tanpa perlu memperbarui data secara manual.
- **Pencarian & filter** — cari berdasarkan nama/merek, filter kategori, filter status, dan urutkan data.
- **Data demo** — 13 produk contoh yang mencakup keempat status.
- **UI responsif** — sidebar, kartu statistik, tabel produk, dan formulir yang nyaman di desktop maupun ponsel.

### Aturan status

| Status | Kondisi | Label |
|---|---|---|
| **Aman** | Lebih dari 30 hari lagi | Hijau |
| **Segera Kedaluwarsa** | 0–30 hari lagi | Kuning |
| **Kedaluwarsa Hari Ini** | Tanggal kedaluwarsa = hari ini | Oranye (label khusus) |
| **Kedaluwarsa** | Tanggal sudah terlewati | Merah |

> Catatan: pada filter status, pilihan **Kedaluwarsa** menampilkan produk yang sudah lewat **dan** yang kedaluwarsa hari ini, sedangkan pilihan **Kedaluwarsa Hari Ini** khusus menampilkan produk dengan tanggal hari ini. Kartu statistik "Kedaluwarsa" juga menghitung produk kedaluwarsa hari ini.

---

## Struktur proyek

```
PantauExp/
├── index.php              # Dashboard statistik
├── products.php           # Daftar produk + pencarian & filter
├── product_create.php     # Formulir tambah produk
├── product_show.php       # Detail produk
├── product_edit.php       # Formulir edit produk
├── product_delete.php     # Handler hapus (POST + CSRF)
├── database.sql           # Skema database + data demo
├── config/
│   ├── config.php         # Konfigurasi DB, zona waktu, batas status
│   └── database.php       # Koneksi PDO
├── includes/
│   ├── functions.php      # Helper: status, validasi, query, CSRF, flash
│   ├── header.php         # Layout header + sidebar
│   ├── footer.php         # Layout footer
│   └── product_form.php   # Partial formulir produk (tambah/edit)
└── assets/
    ├── css/app.css        # Gaya tambahan
    ├── js/app.js          # Interaksi UI (sidebar, konfirmasi hapus, dll.)
    └── vendor/
        ├── tailwind.min.js  # Tailwind CSS (lokal, tanpa internet)
        └── lucide.min.js    # Lucide Icons (lokal, tanpa internet)
```

---

## Struktur database

Database: `pantauexp` — tabel `products`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | Primary key |
| `name` | `VARCHAR(100) NOT NULL` | Nama produk |
| `brand` | `VARCHAR(100) NULL` | Merek (opsional) |
| `category` | `ENUM(...) NOT NULL` | Makanan, Minuman, Obat-obatan, Kosmetik, Kebutuhan Rumah Tangga |
| `quantity` | `INT UNSIGNED NOT NULL DEFAULT 1` | Jumlah unit |
| `expiry_date` | `DATE NOT NULL` | Tanggal kedaluwarsa |
| `notes` | `VARCHAR(500) NULL` | Catatan (opsional) |
| `created_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP` | Waktu dibuat |
| `updated_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE` | Waktu diperbarui |

Indeks: `idx_expiry_date`, `idx_category`, `idx_name`.

---

## Konfigurasi MySQL

Pengaturan ada di `config/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'pantauexp');
define('DB_USER', 'root');
define('DB_PASS', '');       // isi password MySQL Anda jika ada
```

Nilai ini juga dapat diatur lewat environment variable (berguna untuk Laragon/XAMPP dengan password berbeda):

| Variabel | Default |
|---|---|
| `PANTAUEXP_DB_HOST` | `127.0.0.1` |
| `PANTAUEXP_DB_PORT` | `3306` |
| `PANTAUEXP_DB_NAME` | `pantauexp` |
| `PANTAUEXP_DB_USER` | `root` |
| `PANTAUEXP_DB_PASS` | *(kosong)* |

Zona waktu aplikasi diatur ke **Asia/Makassar (WITA)** di `config/config.php`.

---

## Cara menjalankan

### 1. Siapkan database

Pastikan server MySQL berjalan (di Laragon: klik **Start All**), lalu impor `database.sql`:

```bash
mysql -u root -p < database.sql
```

Jika `mysql` juga tidak dikenali di PowerShell, gunakan path lengkap Laragon:

```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root < database.sql
```

Atau buka **Laragon → MySQL → Terminal** dan jalankan perintah impor di sana.

Perintah ini membuat database `pantauexp`, tabel `products`, dan mengisi 13 produk demo. Tanggal demo dibuat relatif terhadap hari impor sehingga keempat status langsung terlihat.

> **Reset data demo:** jalankan ulang perintah impor di atas. Skrip akan menghapus tabel lalu membuatnya kembali.

### 2. Jalankan aplikasi

**Opsi A — Windows (paling mudah):**

Klik dua kali **`start.bat`** di folder project. Skrip akan mencari PHP dari Laragon/XAMPP secara otomatis, menyalakan server di jendela terpisah, menunggu sampai siap, lalu membuka <http://127.0.0.1:8000> di browser.

**Opsi B — Terminal, jika `php` ada di PATH:**

```bash
cd PantauExp
php -S 127.0.0.1:8000
```

Buka **<http://127.0.0.1:8000>**. Gunakan `127.0.0.1`, bukan `localhost`, agar tidak tertukar antara IPv4 dan IPv6.

Jika muncul pesan *`php : The term 'php' is not recognized`*, artinya PHP belum masuk PATH. Gunakan `start.bat`, atau panggil PHP dengan path lengkap, misalnya di Laragon:

```powershell
& "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe" -S 127.0.0.1:8000
```

Cara permanen (sekali saja): tambahkan folder PHP ke **Environment Variables → Path** (User), lalu buka terminal baru.

**Opsi C — Laragon / XAMPP (via Apache):**

Letakkan folder `PantauExp` di direktori web (`laragon/www` atau `htdocs`), lalu buka `http://localhost/PantauExp/`.

### 3. Mulai menggunakan

- Buka **Dashboard** untuk melihat ringkasan.
- Klik **Tambah Produk** untuk mencatat produk baru.
- Gunakan **Produk** untuk mencari, memfilter, melihat detail, mengedit, atau menghapus produk.

---

## Keamanan & validasi

- Seluruh query menggunakan **PDO prepared statements** (tanpa konkatenasi input).
- Semua output di-escape dengan `htmlspecialchars` (`e()`).
- Formulir tambah/edit/hapus dilindungi **token CSRF**; hapus hanya menerima **POST**.
- Validasi server-side: nama wajib (≤100 karakter), kategori harus valid, jumlah 1–1.000.000, tanggal harus format `Y-m-d` yang wajar, catatan ≤500 karakter.
- Pesan error koneksi database tidak menampilkan kredensial.
