# KameraKu: Aplikasi Jual Beli Kamera (Laravel 13)

Aplikasi web toko jual beli kamera untuk admin toko. Admin login, mengelola data kamera, mencatat transaksi jual dan beli (stok kamera ikut berubah otomatis), lalu mencetak nota setiap transaksi atau menyimpannya sebagai PDF.

## Ketentuan tugas dan letaknya di kode

| Ketentuan | Implementasi |
| --- | --- |
| 1. Autentikasi | Halaman login (`/`), `AuthController` (login, logout), semua halaman data dilindungi middleware `auth`, login dibatasi 5 percobaan per menit |
| 2. CRUD minimal 2 tabel berelasi | Tabel `cameras` dan `transactions`, relasi satu kamera punya banyak transaksi (`transactions.camera_id` foreign key ke `cameras.id`). CRUD lengkap di `CameraController` dan `TransactionController` |
| 3. Cetak/simpan dokumen | Nota transaksi di `/transactions/{id}/print` dengan tombol **Cetak / Simpan PDF** (dialog cetak browser, pilih "Save as PDF" untuk menyimpan) |

## Struktur tabel

| Tabel | Kolom |
| --- | --- |
| `cameras` | `id`, `nama`, `merk`, `jenis` (DSLR, Mirrorless, Kamera Saku, Action Cam), `harga`, `stok`, `deskripsi` |
| `transactions` | `id`, `camera_id` (FK), `tipe` (Jual/Beli), `nama_pelanggan`, `jumlah`, `harga_satuan`, `tanggal` |

Aturan bisnis:

- Transaksi **Jual** mengurangi stok, transaksi **Beli** menambah stok.
- Penjualan melebihi stok ditolak dengan pesan "Stok ... tidak cukup".
- Edit atau hapus transaksi otomatis mengoreksi stok. Hapus pembelian ditolak jika kameranya sudah terjual.
- Kamera yang sudah punya transaksi tidak bisa dihapus, supaya riwayat transaksi tidak hilang.

## Cara menjalankan (Laragon)

1. Ekstrak zip ke `C:\laragon\www\` sehingga menjadi `C:\laragon\www\toko-kamera`.
2. Buka Laragon, klik **Start All**, lalu klik **Terminal**.
3. Jalankan:

   ```
   cd toko-kamera
   setup.bat
   ```

   Script menjalankan `composer install`, membuat `.env`, `php artisan migrate` (pilih **Yes** saat ditanya membuat database `db_kamera`), lalu `php artisan db:seed` untuk akun admin.
4. Klik **Stop** lalu **Start All** lagi supaya virtual host `toko-kamera.test` terbentuk.
5. Buka http://toko-kamera.test dan login dengan `admin@kameraku.com` / `admin123`.

Memakai XAMPP: ekstrak ke `C:\xampp\htdocs\toko-kamera`, nyalakan Apache dan MySQL, jalankan `setup.bat` dari terminal di folder itu, lalu `php artisan serve` dan buka http://127.0.0.1:8000.

Kebutuhan: PHP 8.3 atau lebih baru (cek `php -v`), Composer, MySQL, dan internet untuk `composer install` serta Tailwind CDN.

## Cara memakai

1. Menu **Kamera**: tambah kamera lewat tombol "+ Tambah Kamera", edit dengan ikon pensil, hapus dengan ikon tempat sampah.
2. Menu **Transaksi**: tambah transaksi, pilih tipe Jual atau Beli dan kameranya. Harga satuan terisi otomatis dari harga kamera dan masih bisa diubah.
3. Klik ikon printer di baris transaksi untuk membuka nota, lalu **Cetak / Simpan PDF**.
4. **Keluar** di pojok kanan atas untuk logout.

## Menjalankan test (opsional)

```
vendor\bin\phpunit
```

Test memakai SQLite di memori. Jika muncul `could not find driver`, aktifkan ekstensi `pdo_sqlite` (Laragon: Menu > PHP > Extensions > pdo_sqlite).

## Masalah umum

| Gejala | Solusi |
| --- | --- |
| `'composer'` atau `'php'` tidak dikenali | Jalankan dari Terminal Laragon |
| Composer menolak karena PHP terlalu lama | Ganti versi PHP Laragon ke 8.3 atau lebih baru |
| `Failed to open stream: Permission denied` saat composer install | Pastikan hanya satu proses Composer yang jalan (matikan ekstensi Composer di VS Code), hapus folder `vendor`, jalankan ulang |
| `SQLSTATE[HY000] [2002]` | MySQL belum jalan; klik Start All |
| `toko-kamera.test` tidak bisa dibuka | Stop lalu Start All di Laragon, atau pakai `php artisan serve` |
| Tampilan polos tanpa warna | Tailwind CDN butuh internet |
| `Too Many Requests` di halaman login | Salah login 5 kali dalam 1 menit; tunggu 1 menit |
