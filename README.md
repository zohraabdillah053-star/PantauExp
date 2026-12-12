# PantauExp — Sistem Pemantauan Kedaluwarsa Produk

Aplikasi web untuk mencatat dan memantau tanggal kedaluwarsa produk sehari-hari: makanan, minuman, obat-obatan, kosmetik, dan kebutuhan rumah tangga. Status setiap produk dihitung otomatis setiap hari, sehingga Anda tahu produk mana yang masih aman, hampir kedaluwarsa, atau sudah lewat.

Dibangun dengan **PHP Native 8+**, **MySQL**, **PDO (prepared statements)**, **Tailwind CSS**, dan **Lucide Icons**. Tidak memerlukan login — aplikasi langsung bisa dipakai.

> **Demo live:** <https://pantauexp.infinityfreeapp.com> — langsung bisa dicoba tanpa login. Untuk mencoba di komputer sendiri, ikuti bagian [Cara Menjalankan Aplikasi](#cara-menjalankan-aplikasi).

---

## Tampilan Aplikasi

Berikut tangkapan layar aplikasi (berkas gambar ada di folder `capture/`). Tampilannya sama dengan [demo live](https://pantauexp.infinityfreeapp.com).

**1. Dashboard** — kartu statistik, ringkasan distribusi status, dan daftar "Perlu Perhatian".

![Dashboard PantauExp: statistik produk aman, segera kedaluwarsa, dan kedaluwarsa](capture/dashboard.png)

**2. Daftar Produk** — pencarian, filter kategori/status, dan tabel produk dengan label status berwarna.

![Daftar Produk PantauExp: tabel produk dengan filter dan label status](capture/daftar-produk.png)

**3. Tambah Produk** — formulir input dengan validasi dan penghitung catatan.

![Formulir Tambah Produk PantauExp](capture/tambah-produk.png)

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
| **Aman** | Lebih dari 30 hari lagi | Pink |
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
├── start.bat              # Jalankan server lokal + akses LAN
├── allow_firewall.bat     # Buka port 8000 di firewall Windows
├── config/
│   ├── config.php         # Konfigurasi DB, zona waktu, batas status
│   └── database.php       # Koneksi PDO
├── includes/
│   ├── functions.php      # Helper: status, validasi, query, CSRF, flash
│   ├── header.php         # Layout header + sidebar
│   ├── footer.php         # Layout footer
│   └── product_form.php   # Partial formulir produk (tambah/edit)
├── capture/
│   ├── dashboard.png      # Screenshot dashboard (dipakai di README)
│   ├── daftar-produk.png  # Screenshot daftar produk
│   └── tambah-produk.png  # Screenshot formulir tambah produk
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

## Cara Menjalankan Aplikasi

### Ringkasan cepat (3 langkah)

| Langkah | Yang dilakukan | Hasil |
|---|---|---|
| 1 | Impor `database.sql` | Database `pantauexp`, tabel `products`, dan 13 produk demo |
| 2 | Jalankan `start.bat` (Windows) atau `php -S 0.0.0.0:8000` | Server lokal aktif di port 8000 |
| 3 | Buka <http://127.0.0.1:8000> | Dashboard siap dipakai, tanpa login |

**Prasyarat:** PHP 8.0+ dengan ekstensi `pdo_mysql`, MySQL 8 (atau MariaDB 10.4+), dan browser modern. Tidak ada langkah `composer install` maupun `npm install` — Tailwind dan Lucide sudah disimpan di `assets/vendor/` sehingga UI tetap rapi tanpa internet (font Inter dimuat dari Google Fonts dan otomatis diganti font sistem bila offline).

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

Klik dua kali **`start.bat`** di folder project. Skrip akan mencari PHP dari Laragon/XAMPP secara otomatis, mendeteksi IP LAN, menyalakan server di jendela terpisah, menunggu sampai siap, lalu membuka <http://127.0.0.1:8000> di browser. Alamat untuk device lain juga ditampilkan di jendela skrip.

**Opsi B — Terminal, jika `php` ada di PATH:**

```bash
cd PantauExp
php -S 0.0.0.0:8000
```

Buka **<http://127.0.0.1:8000>**. Gunakan `127.0.0.1`, bukan `localhost`, agar tidak tertukar antara IPv4 dan IPv6. Bind ke `0.0.0.0` (bukan `127.0.0.1`) agar aplikasi bisa diakses dari device lain di jaringan yang sama.

Jika muncul pesan *`php : The term 'php' is not recognized`*, artinya PHP belum masuk PATH. Gunakan `start.bat`, atau panggil PHP dengan path lengkap, misalnya di Laragon:

```powershell
& "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe" -S 0.0.0.0:8000
```

Cara permanen (sekali saja): tambahkan folder PHP ke **Environment Variables → Path** (User), lalu buka terminal baru.

**Opsi C — Laragon / XAMPP (via Apache):**

Letakkan folder `PantauExp` di direktori web (`laragon/www` atau `htdocs`), lalu buka `http://localhost/PantauExp/`. Agar bisa diakses device lain, jalankan Apache dengan **Listen** `0.0.0.0:80` dan pastikan firewall mengizinkan port 80 (Laragon: menu **Preferences → Apache → Allow access from LAN**, atau klik kanan tray → **www → Allow LAN**).

### 3. Akses dari device lain (jaringan yang sama)

1. Pastikan komputer server dan device lain (HP/laptop) terhubung ke **jaringan/Wi-Fi yang sama**.
2. Jalankan `start.bat`. Jendela skrip menampilkan dua alamat, contoh:
   ```
   Lokal     : http://127.0.0.1:8000
   Jaringan  : http://192.168.1.130:8000
   ```
3. Buka alamat **Jaringan** tersebut di browser device lain, misalnya `http://192.168.1.130:8000`.
4. Jika belum bisa dibuka, kemungkinan **firewall Windows** memblokir port 8000. Saat pertama menjalankan `start.bat`, jawab **Y** pada pertanyaan "Buka firewall sekarang?" lalu klik **Yes** pada dialog UAC. Bisa juga jalankan `allow_firewall.bat` secara manual (klik kanan → **Run as administrator**), atau buka port dengan perintah:
   ```powershell
   netsh advfirewall firewall add rule name="PantauExp PHP Server (TCP 8000)" dir=in action=allow protocol=TCP localport=8000
   ```

Catatan:

- IP LAN bisa berubah jika komputer memakai DHCP. Cek ulang alamat di jendela `start.bat` atau dengan `ipconfig`.
- Jika port 8000 sudah dipakai server lama, tutup jendela **"PantauExp Server"** terlebih dahulu lalu jalankan `start.bat` lagi supaya server mendengarkan di semua interface.
- Sebagian jaringan publik/kantor mengaktifkan **client isolation** sehingga antar-device tidak bisa saling terhubung. Gunakan hotspot/Wi-Fi rumah untuk pengujian.
- Hanya perangkat di jaringan yang sama yang bisa mengakses. Jangan membuka port ini langsung ke internet tanpa proteksi, karena aplikasi tidak memiliki login.

### 4. Mulai menggunakan

- Buka **Dashboard** untuk melihat ringkasan.
- Klik **Tambah Produk** untuk mencatat produk baru.
- Gunakan **Produk** untuk mencari, memfilter, melihat detail, mengedit, atau menghapus produk.

---

## Cara Kerja Aplikasi

Aplikasi ini tidak memakai framework maupun build tool. Setiap halaman adalah skrip PHP mandiri yang dijalankan **satu kali per permintaan**: membaca input, mengambil data dari MySQL, lalu mencetak HTML lengkap. Tidak ada state di server selain session (untuk token CSRF dan pesan flash).

### 1. Siklus satu permintaan

```
Browser (GET/POST)
   │
   ├── index.php, products.php, product_create.php, product_show.php,
   │   product_edit.php, product_delete.php
   │        │
   │        ├── includes/functions.php   → helper: e(), status, validasi, query
   │        │        └── config/database.php → koneksi PDO (singleton)
   │        │                 └── MySQL: pantauexp.products
   │        ├── includes/header.php      → layout, sidebar, pesan flash
   │        └── includes/footer.php      → pemuatan Lucide + app.js
   │
   └── HTML + CSS + JS dikirim kembali ke browser
```

1. Halaman memanggil `includes/functions.php`, yang otomatis membuka koneksi database lewat `db()`.
2. Input dibaca dari `$_GET` (pencarian, filter, `id`) atau `$_POST` (formulir).
3. Untuk permintaan POST: token CSRF diverifikasi → data divalidasi → `INSERT`/`UPDATE`/`DELETE` dijalankan dengan prepared statement → pesan flash disimpan di session → **redirect** (pola POST–Redirect–GET, sehingga refresh tidak mengirim ulang data).
4. Data diambil dengan query `SELECT` dan di-escape saat dicetak.
5. Setiap baris produk dihitung statusnya saat halaman dirender (lihat bagian berikut).
6. `header.php` membungkus konten dengan sidebar dan navigasi, `footer.php` memuat ikon Lucide serta `app.js`.

### 2. Perhitungan status (inti aplikasi)

Kolom **status tidak disimpan di database**. Yang disimpan hanya `expiry_date`, dan status dihitung ulang setiap kali halaman dibuka:

| Fungsi | Tugas |
|---|---|
| `today()` | Tanggal hari ini di zona **Asia/Makassar** (WITA), format `Y-m-d` |
| `days_left($expiry)` | Selisih hari: positif (masih depan), `0` (hari ini), negatif (sudah lewat) |
| `product_status($expiry)` | Mengubah selisih hari menjadi `safe`, `soon`, `today`, atau `expired` |
| `status_meta($status)` | Label, warna badge, dan warna titik status |
| `get_stats()` | Menghitung jumlah tiap status untuk dashboard |

Contoh dengan tanggal hari ini **12 Desember 2026**:

| `expiry_date` | `days_left()` | Status | Tampilan |
|---|---|---|---|
| 2026-12-11 | −1 | `expired` | Kedaluwarsa (merah) |
| 2026-12-12 | 0 | `today` | Kedaluwarsa Hari Ini (oranye) |
| 2026-12-13 | 1 | `soon` | Segera Kedaluwarsa (kuning) |
| 2027-01-11 | 30 | `soon` | Segera Kedaluwarsa (kuning) |
| 2027-01-12 | 31 | `safe` | Aman (pink) |

Konsekuensinya:

- **Tidak perlu cron job atau pembaruan manual.** Saat tanggal berganti, produk yang tadinya "Segera" otomatis menjadi "Kedaluwarsa Hari Ini" lalu "Kedaluwarsa" ketika halaman dibuka.
- **Filter status dijalankan di PHP**, bukan di SQL, karena hasilnya bergantung pada tanggal hari ini. Query mengambil data lebih dulu, lalu `array_filter()` menyaring baris sesuai status.
- **Statistik** dihitung dari satu query (`SELECT expiry_date FROM products`), lalu dikelompokkan per status. Produk kedaluwarsa hari ini ikut dihitung pada kartu "Kedaluwarsa".

### 3. Session, CSRF, dan pesan flash

- `session_start()` dipakai untuk menyimpan token CSRF dan pesan sekali tampil.
- Token dibuat dengan `random_bytes(32)` dan dibandingkan memakai `hash_equals()`.
- Setelah aksi berhasil/gagal, halaman melakukan redirect; pesan diambil sekali oleh `get_flash()` lalu dihapus, sehingga tidak muncul lagi saat halaman di-refresh.
- Sesi formulir yang kedaluwarsa (token tidak cocok) ditolak dengan pesan "Sesi formulir tidak valid".

### 4. Lapisan tampilan

- **Tailwind CSS** dijalankan dari `assets/vendor/tailwind.min.js` (versi browser) dan membuat kelas utilitas saat halaman dimuat; `assets/css/app.css` menambahkan penyesuaian kecil (scrollbar, animasi, ukuran font input di HP).
- **Lucide Icons** dirender oleh `assets/js/app.js` dengan mengganti elemen `data-lucide` menjadi SVG.
- **`app.js`** juga menangani buka/tutup sidebar di HP, konfirmasi hapus, hitung karakter catatan, dan auto-hide notifikasi.

---

## Alur Kerja Aplikasi

### A. Alur pengguna secara keseluruhan

```
Buka aplikasi → Dashboard (index.php)
     │              ├── kartu Total / Aman / Segera / Kedaluwarsa
     │              ├── daftar "Perlu Perhatian" (expired, today, soon)
     │              └── ringkasan distribusi status
     │
     ├── Tambah Produk (product_create.php)
     │        └── isi formulir → validasi → simpan → notifikasi → Daftar Produk
     │
     └── Produk (products.php)
              ├── cari nama/merek, filter kategori, filter status, urutkan
              ├── klik produk → Detail (product_show.php)
              │        ├── Edit (product_edit.php) → simpan → kembali ke Detail
              │        └── Hapus → konfirmasi → data terhapus → Daftar Produk
              └── tambah produk baru dari halaman ini
```

### B. Alur menambah produk

1. Pengguna membuka **Tambah Produk** (`product_create.php`). Formulir tampil kosong dengan jumlah default `1`.
2. Pengguna mengisi nama, merek (opsional), kategori, jumlah, tanggal kedaluwarsa, dan catatan (opsional).
3. Saat **Simpan Produk** ditekan, server memeriksa token CSRF.
4. `validate_product()` memvalidasi seluruh isian. Bila ada yang salah, formulir ditampilkan lagi **dengan data yang sudah diisi** dan daftar pesan error; tidak ada data yang disimpan.
5. Bila valid, data disimpan dengan `INSERT` (prepared statement), pesan sukses disimpan di session, lalu pengguna diarahkan ke **Daftar Produk**.
6. Produk baru langsung tampil dengan badge status hasil perhitungan tanggal.

### C. Alur mengedit produk

1. Dari Daftar Produk atau halaman Detail, klik **Edit** → `product_edit.php?id=...`.
2. ID divalidasi; bila tidak ada, pengguna dikembalikan ke daftar dengan pesan "Produk tidak ditemukan".
3. Formulir terisi data lama. Setelah **Simpan Perubahan**, alurnya sama seperti tambah (CSRF → validasi → `UPDATE`), lalu diarahkan ke halaman Detail yang sudah diperbarui.

### D. Alur menghapus produk

1. Klik ikon **Hapus** → browser menampilkan dialog konfirmasi (atribut `data-confirm`).
2. Bila disetujui, formulir mengirim **POST** berisi `id` dan token CSRF ke `product_delete.php`.
3. Server menolak permintaan tanpa token yang sah, lalu menghapus baris dan menampilkan notifikasi.
4. Menghapus lewat URL/`GET` tidak akan bekerja — handler hanya menerima POST.

### E. Alur harian (otomatis, tanpa aksi pengguna)

```
Hari berganti (Asia/Makassar)
        │
        ▼
Halaman dibuka → today() dan days_left() dihitung ulang
        │
        ▼
Badge, kartu statistik, filter, dan "Perlu Perhatian" ikut berubah
        │
        ▼
Aman (31 hari) → Segera (30 hari) → Hari Ini (0 hari) → Kedaluwarsa (−1 hari)
```

### F. Ringkasan status dalam satu diagram

```
            expiry_date
                 │
        ┌────────┴─────────┐
        │        │         │
   days < 0   days = 0   1 ≤ days ≤ 30        days > 30
        │        │         │                    │
   Kedaluwarsa  Hari Ini  Segera Kedaluwarsa    Aman
     (merah)    (oranye)      (kuning)          (pink)
```

---

## Keamanan & validasi

- Seluruh query menggunakan **PDO prepared statements** (tanpa konkatenasi input).
- Semua output di-escape dengan `htmlspecialchars` (`e()`).
- Formulir tambah/edit/hapus dilindungi **token CSRF**; hapus hanya menerima **POST**.
- Validasi server-side: nama wajib (≤100 karakter), kategori harus valid, jumlah 1–1.000.000, tanggal harus format `Y-m-d` yang wajar, catatan ≤500 karakter.
- Pesan error koneksi database tidak menampilkan kredensial.
