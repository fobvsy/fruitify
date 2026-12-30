<p align="center">
  <img src="public/images/fruitify-logo.png" alt="Logo Fruitify" width="180">
</p>

# Fruitify

Aplikasi web penjualan buah segar dan edukasi gizi buah untuk mahasiswa, dibangun dengan Laravel, Blade, dan Tailwind CSS.

---

## Fitur Utama

### Pengunjung & Mahasiswa
- **Beranda (`/`):** Menampilkan sorotan buah pilihan harian, tampilan ringkas 9 produk buah segar, dan sorotan artikel edukasi terbaru.
- **Katalog Buah (`/buah`):** Pencarian nama/deskripsi buah, filter berdasarkan kategori dan ketersediaan stok, serta pengurutan harga dan nama.
- **Artikel Edukasi (`/artikel` & `/artikel/{slug}`):** Daftar artikel dengan filter topik dan pencarian. Halaman detail menyajikan panduan jenis buah berkualitas, kandungan gizi utama, checklist tips pemilihan buah, serta seksi **Rekomendasi Buah Terkait** yang terhubung langsung ke katalog dan keranjang belanja.
- **Autentikasi & Hak Akses (`/login`, `/register`):** Registrasi akun mahasiswa, login dengan pemisahan hak akses (`role:mahasiswa` dan `role:admin`), serta logout.
- **Keranjang & Checkout (`/cart`, `/checkout`):** Tambah buah langsung dari katalog atau artikel, ubah jumlah dengan validasi stok, pilih metode pembayaran (Transfer Bank, QRIS, COD), dan buat pesanan.
- **Riwayat Pesanan (`/orders`, `/orders/{order}`):** Memantau progres pesanan (`pending`, `diproses`, `dikirim`, `selesai`, `dibatalkan`), detail item, dan pembatalan mandiri selama pesanan masih menunggu pembayaran.
- **Halaman Tentang (`/tentang`):** Informasi ringkas aplikasi dan tim pengembang.

### Panel Administrator (`/admin`)
- **Dashboard Admin (`/admin`):** Ringkasan pendapatan selesai, total pesanan, akun mahasiswa & artikel tayang, kesehatan stok katalog, status pesanan, pesanan terbaru, dan daftar buah terlaris.
- **CRUD Produk Buah (`/admin/products`, `/products/create`, `/products/{id}/edit`):** Daftar buah dijual lengkap dengan pencarian, filter kategori/stok, tambah/edit/hapus produk, dan unggah foto buah.
- **CRUD Kategori (`/categories`):** Kelola kategori buah dengan jumlah produk tertaut dan proteksi agar kategori yang masih digunakan tidak terhapus.
- **CRUD Artikel Edukasi (`/admin/articles`):** Tulis, pratinjau, perbarui, dan hapus artikel edukasi (termasuk status `published`/`draft`, gambar sampul, panduan jenis buah, kandungan gizi, tips pemilihan, serta tautan multi-produk terkait).
- **Manajemen Pesanan (`/admin/orders`):** Filter pesanan masuk, perbarui status pesanan & pembayaran, pengembalian stok otomatis saat pesanan dibatalkan, serta hapus riwayat pesanan dibatalkan.

---

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.17`
- **Frontend:** Laravel Blade, Tailwind CSS `^4.0`, Vite `^8.0`
- **Database:** SQLite (default pengembangan) / kompatibel dengan MySQL
- **Testing:** PHPUnit `^12.5`

---

## Struktur Database

Migrasi berada di `database/migrations/` dan mencakup tabel berikut:

- `users`: akun pengguna dengan kolom `role` (`admin` / `mahasiswa`), `phone`, dan `address`
- `categories`: kategori buah
- `products`: data produk buah (`category_id`, `name`, `price`, `stock`, `description`, `image`)
- `carts`: item keranjang belanja per mahasiswa
- `orders` & `order_items`: data transaksi, metode pembayaran, status pesanan/pembayaran, dan rincian item
- `education_articles`: panduan jenis buah (`fruit_guide`), kandungan gizi (`nutrition_info`), tips pemilihan (`selection_tips`), konten lengkap, sampul, dan status publikasi
- `education_article_product`: tabel pivot relasi many-to-many antara artikel edukasi dan produk buah terkait

---

## Cara Menjalankan di Lokal

Pastikan **PHP 8.3+**, **Composer**, dan **Node.js (npm)** sudah terpasang.

```bash
# 1. Clone repository
git clone https://github.com/fobvsy/fruitify.git
cd fruitify

# 2. Install dependency PHP & frontend
composer install
npm install

# 3. Siapkan file environment & application key
cp .env.example .env
php artisan key:generate

# 4. Buat file database SQLite (jika belum ada)
touch database/database.sqlite

# 5. Buat symlink storage untuk foto produk & artikel
php artisan storage:link

# 6. Jalankan migrasi dan seeder (akun demo, 3 kategori, 9 buah + foto, 4 artikel)
php artisan migrate --seed

# 7. Build aset Tailwind CSS & jalankan server
npm run build
php artisan serve
```

Buka aplikasi di `http://127.0.0.1:8000`.

Untuk mode pengembangan dengan auto-reload CSS:
```bash
npm run dev
```

---

## Akun Demo (Hasil Seeding)

Setelah menjalankan `php artisan db:seed`, tersedia dua akun awal dari `DatabaseSeeder.php`:

- **Admin:** `admin@fruitify.test` / `password`
- **Mahasiswa:** `mahasiswa@fruitify.test` / `password`

Untuk deployment produksi, ganti kredensial admin bawaan melalui variabel environment `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` sebelum menjalankan seeder.

---

## Pengujian

```bash
php artisan test
```

*(Jika sebelumnya menjalankan `composer install --no-dev`, jalankan `composer install` terlebih dahulu agar PHPUnit tersedia.)*

---

## Tim Pengembang

- Farrel Fernanda Raditya
- Syahru Romadhon
- Indratama Faturohim
