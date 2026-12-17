# Glow Beauty Store — CodeIgniter 4 (v2)

Aplikasi manajemen toko kecantikan: Dashboard, Kasir/Transaksi, Produk + stok, Toko,
**Login & role akses, Laporan Excel, Log aktivitas, Manajemen pengguna**.

## Cara Pasang (project baru)

1. Buat project CodeIgniter 4:

       composer create-project codeigniter4/appstarter glow_beauty

2. Ekstrak isi ZIP ini ke folder `glow_beauty` (pilih **Replace / Timpa**). Folder `app/`, `database/` dan `.env` ikut tergabung.
3. Pasang library Excel (wajib untuk fitur export):

       cd glow_beauty
       composer require phpoffice/phpspreadsheet

4. Buka HeidiSQL, jalankan `database/glow_beauty_db_mariadb.sql` (membuat database + data contoh + akun contoh).
5. Sesuaikan user/password database di `.env` bila perlu.
6. Jalankan: `php spark serve` → buka http://localhost:8080

> Syarat: PHP 8.1+ dengan ekstensi `intl`, `mbstring`, `mysqli`, `zip`, `gd` (XAMPP: aktifkan di php.ini).
> Tampilan memakai CDN (Tailwind, Alpine.js, Chart.js, Bootstrap Icons) sehingga perlu internet.

## Meng-upgrade dari versi sebelumnya

Database lama **jangan** di-import ulang. Cukup:

1. Timpa folder `app/` dengan isi ZIP ini.
2. Jalankan `composer require phpoffice/phpspreadsheet`.
3. Jalankan `database/upgrade_v2.sql` **satu kali** (data lama aman). Stok awal produk diisi sementara 100 — sesuaikan di menu Produk.

## Akun contoh (GANTI PASSWORD setelah login pertama!)

| Role    | Username | Password    |
|---------|----------|-------------|
| Admin   | admin    | admin123    |
| Manajer | manajer  | manajer123  |
| Kasir   | kasir    | kasir123    |

## Hak akses

| Fitur                                   | Admin | Manajer | Kasir          |
|-----------------------------------------|:-----:|:-------:|:--------------:|
| Dashboard                               | ✔ semua | ✔ semua | ✔ miliknya    |
| Transaksi baru & cetak struk            | ✔     | ✔       | ✔              |
| Lihat daftar transaksi                  | ✔ semua | ✔ semua | ✔ miliknya    |
| Batalkan transaksi (stok dikembalikan)  | ✔     | ✔       | ✘              |
| Lihat produk                            | ✔     | ✔       | ✔              |
| Tambah / ubah / hapus produk & stok     | ✔     | ✔       | ✘              |
| CRUD toko                               | ✔     | ✔       | ✘              |
| Laporan penjualan & export Excel        | ✔     | ✔       | ✘              |
| Kelola pengguna                         | ✔     | ✘       | ✘              |
| Log aktivitas                           | ✔     | ✘       | ✘              |

## Fitur

- **Login & role** (admin / manajer / kasir): password di-hash (bcrypt), session di-regenerate saat login,
  pembatasan percobaan login (5× gagal → blokir 5 menit), akun nonaktif/role yang diubah langsung berlaku.
- **Kasir otomatis**: nama kasir & id diambil dari akun yang login; tanggal/jam kasir diisi server (tidak bisa dimanipulasi).
- **Stok produk**: stok berkurang otomatis saat transaksi, dicek ulang di database (anti stok minus saat dua kasir bersamaan),
  dikembalikan saat transaksi dibatalkan. Ada batas *stok minimum* dan peringatan "Perlu Restok" di dashboard.
- **Laporan** (`/laporan`): filter periode, toko, kasir; ringkasan omzet/diskon/rata-rata, penjualan harian, produk terlaris, per kasir.
- **Export Excel** (`.xlsx`): 5 sheet — Ringkasan, Transaksi, Detail Item, Produk Terlaris, Per Kasir
  (auto-filter, freeze header, format Rupiah, total memakai rumus SUBTOTAL). Plus laporan stok produk.
- **Log aktivitas** (admin): login/logout, tambah-ubah-hapus data, transaksi, export.
- **Akun saya**: ganti password sendiri.
- CRUD Produk, Toko, Pengguna dengan validasi, proteksi hapus (FK RESTRICT) dan CSRF di semua route.

## Catatan teknis

- Filter `auth` dan `role` didaftarkan lewat `app/Config/Registrar.php` (tanpa mengubah `Config/Filters.php`).
  Bila muncul error *"has no filter alias"*, tambahkan manual di `app/Config/Filters.php` pada `$aliases`:

      'auth' => \App\Filters\AuthFilter::class,
      'role' => \App\Filters\RoleFilter::class,

- Throttle login memakai cache CodeIgniter → folder `writable/` harus dapat ditulis.
- Untuk produksi: set `CI_ENVIRONMENT = production` di `.env`, ganti semua password contoh, dan isi `encryption.key`
  (`php spark key:generate`).
