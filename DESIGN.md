# Design System & Development Workflow — Fruitify

Dokumen ini menjadi panduan standar desain antarmuka (UI/UX), tata letak (_layout_), komponen **Tailwind CSS**, serta alur kerja pengembangan tim untuk aplikasi web **Fruitify** (_Platform Penjualan Buah Berkualitas dan Edukasi Jenis Buah bagi Mahasiswa_).

---

## 1. Identitas Visual, Gaya Desain & Tech Stack UI

- **Tech Stack Styling:** Tailwind CSS (terintegrasi dengan Laravel Blade).
- **Target Pengguna:** Mahasiswa yang mencari buah segar berkualitas dengan harga terjangkau serta informasi gizi yang praktis.
- **Gaya Desain Utama:** **Modern Editorial E-Commerce** (_Editorial Minimalist + Split-Screen + Nested Card_).
  - **Editorial Minimalist:** Mengutamakan ruang kosong (_whitespace_) yang lega, kanvas terang (`bg-stone-50` / `bg-white`), dan tipografi _headline_ berukuran besar dengan jarak baris rapat (_tight leading_) agar terlihat seperti _brand_ ritel modern.
  - **Ritme Layout Dinamis:** Menggunakan perpaduan _Split-Screen 50/50_, _Grid 3–4 Kolom_, _Carousel Promo_, dan _Full-Width Editorial Banner_ agar pengalaman _scrolling_ tidak monoton.
  - **Floating & Nested Cards:** Foto produk diletakkan di dalam bingkai abu-abu lembut di dalam kartu putih (_nested card_), sementara produk unggulan dan artikel edukasi utama ditampilkan sebagai kartu mengambang (_floating card_) di atas foto _lifestyle_.
  - **Dark Visual Anchor:** Menggunakan _footer_ berwarna hijau sangat gelap (`bg-green-950`) sebagai penutup halaman yang kontras dan elegan.
- **Prinsip UX Utama:**
  1. **Zero-Friction Discovery:** _Search bar_ selalu tersedia di Navbar dan _inline filter bar_ langsung tersedia di Hero & Katalog.
  2. **Foto Buah sebagai Fokus Utama:** Latar belakang netral membuat warna alami buah langsung menonjol.
  3. **Scannable & Actionable:** Informasi pada kartu produk ringkas (Foto $\rightarrow$ Nama $\rightarrow$ Harga $\rightarrow$ Tombol Quick-Add Keranjang).

---

## 2. Color Palette ("Fresh Orchard — Editorial Edition")

Menggantikan aksen hitam pekat pada gaya editorial klasik menjadi **Hijau Segar & Hijau Gelap** agar identitas buah organik tetap kuat.

### Tabel Warna Utama

| Peran Warna            | Nama Warna       | Kode HEX  | Kelas Tailwind                      | Penggunaan Utama                                                                     |
| :--------------------- | :--------------- | :-------- | :---------------------------------- | :----------------------------------------------------------------------------------- |
| **Primary**            | Fresh Leaf Green | `#16A34A` | `bg-green-600` / `text-green-600`   | Tombol utama (_Cari_, _Beli_, _Baca Artikel_, _Gabung_), ikon _quick-add_ keranjang. |
| **Primary Hover**      | Deep Forest      | `#15803D` | `hover:bg-green-700`                | Efek _hover_ tombol utama, _active state_ sidebar Admin.                             |
| **Dark Anchor**        | Deep Pine        | `#052E16` | `bg-green-950`                      | Latar belakang _Footer_ gelap yang elegan dan kontras.                               |
| **Secondary / Accent** | Tangy Citrus     | `#F97316` | `bg-orange-500` / `text-orange-500` | Harga coret promo, _countdown_ diskon, _badge_ keranjang, label _"Hemat Mahasiswa"_. |
| **Soft Tint**          | Mint Mist        | `#F0FDF4` | `bg-green-50`                       | Kotak ikon fitur keunggulan, latar tips edukasi, _badge_ _"Segar"_.                  |
| **Background**         | Warm Alabaster   | `#FAFAF9` | `bg-stone-50`                       | Latar belakang utama halaman (`<body>`).                                             |
| **Card Image Surface** | Soft Cloud       | `#F3F4F6` | `bg-gray-100`                       | Latar kotak foto di dalam kartu produk (_nested image frame_).                       |
| **Surface / Card**     | Pure White       | `#FFFFFF` | `bg-white`                          | Kartu produk, _floating card_ hero/edukasi, form input, modal.                       |
| **Text Primary**       | Charcoal Pine    | `#111827` | `text-gray-900`                     | _Headline_ besar editorial, nama buah, harga utama.                                  |
| **Text Body**          | Slate Dark       | `#4B5563` | `text-gray-600`                     | Deskripsi singkat, subjudul hero, isi artikel edukasi.                               |
| **Text Muted**         | Slate Gray       | `#6B7280` | `text-gray-500`                     | Keterangan berat/stok, tanggal artikel, tautan footer.                               |
| **Border / Divider**   | Soft Gray        | `#E5E7EB` | `border-gray-200`                   | Garis tepi kartu, _input field_, dan pemisah seksi.                                  |
| **Danger / Error**     | Berry Red        | `#DC2626` | `bg-red-600` / `text-red-600`       | Tombol hapus (CRUD), status pesanan dibatalkan, pesan error validasi.                |

### Aturan Proporsi (60-30-10)

- **60% Netral (`bg-stone-50`, `bg-white`, `bg-gray-100`):** Kanvas utama agar foto buah menjadi sorotan.
- **30% Hijau (`bg-green-600`, `bg-green-50`, `bg-green-950`):** Identitas merek, tombol aksi, dan _footer_ gelap.
- **10% Oranye (`bg-orange-500`):** Aksen penarik perhatian (notifikasi keranjang, promo/diskon).

---

## 3. Tipografi

Gunakan kombinasi font dari Google Fonts berikut di file _base layout_ Blade (`layouts/app.blade.php`):

- **Heading / Editorial Title:** `Plus Jakarta Sans` (Weight: `600`, `700`, `800`) — Tegas, modern, dan sangat cocok untuk _headline_ besar bergaya editorial.
- **Body / UI & Artikel Edukasi:** `Inter` (Weight: `400`, `500`, `600`) — Bersih dan nyaman dibaca pada paragraf panjang artikel gizi.

### Skala Ukuran Teks (Tailwind)

- **Hero Headline (`h1`):** `text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 tracking-tight leading-[1.1]`
- **Section Editorial Title (`h2`):** `text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight`
- **Card Title (`h3`):** `text-lg font-semibold text-gray-900`
- **Body Text:** `text-base text-gray-600 leading-relaxed`
- **Meta / Caption:** `text-xs sm:text-sm text-gray-500`

---

## 4. Blueprint Tata Letak Halaman (Landing & Publik)

Susunan seksi pada halaman Beranda mengikuti ritme visual _Editorial E-Commerce_:

1. **Sticky Navbar (`bg-white/95 backdrop-blur border-b border-gray-100`):**
   - **Kiri:** Logo **Fruitify** + Menu (`Beranda`, `Katalog Buah`, `Edukasi`, `Tentang`).
   - **Kanan:** _Search bar_ bulat (`rounded-full bg-gray-50 border-gray-200`) dengan placeholder _"Cari Apel Malang, Pisang..."_ + Ikon Keranjang (dengan _badge_ oranye) & Ikon Profil/Login.
2. **Hero Split-Screen 50/50 (`grid grid-cols-1 lg:grid-cols-2 min-h-[580px]`):**
   - **Kolom Kiri:** Foto _close-up_ buah segar _full-bleed_ + _pill badge_ putih `"Buah Pilihan Hari Ini"` di kiri atas + **Floating Product Card** di bagian bawah (foto mini, nama buah, harga, dan tombol hijau _quick-add_ keranjang).
   - **Kolom Kanan:** _Headline_ besar (_"Buah segar berkualitas, ramah kantong mahasiswa."_), subjudul singkat, dan **Inline Filter Bar** (dropdown `Kategori`, `Kesegaran`, `Harga` + tombol hijau `Cari`).
3. **4-Column Feature Cards (`grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6`):**
   - 4 kartu keunggulan: _Jaminan Segar Harian_, _Harga Ramah Mahasiswa_, _Panduan Gizi Lengkap_, _Pengantaran Cepat Kampus_. Ikon berada di kotak kecil `w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center`.
4. **Promo / Panen Baru Carousel:**
   - Judul terpusat (_"Panen terbaru, jangan sampai kehabisan."_) + _pill badge_ `"Hemat Mahasiswa!"` & _highlight_ oranye, diikuti deretan kartu buah bergaya _nested card_.
5. **Katalog Buah (Grid 3 Kolom):**
   - Judul terpusat (_"Eksplorasi buah sesuai kebutuhanmu."_) + **Inline Filter Bar** terpusat (`Kategori`, `Kesegaran`, `Rentang Harga`, tombol `Cari`) di atas `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6`.
6. **Editorial Banner + Floating Card (Sorotan Modul Edukasi):**
   - Foto latar buah/petani lebar penuh (`rounded-3xl overflow-hidden relative min-h-[460px] flex items-center justify-center`).
   - Di tengahnya terdapat **Floating White Card** (`bg-white rounded-2xl p-8 max-w-xl shadow-xl`) berisi info penulis, judul artikel edukasi unggulan, tanggal terbit, dan tombol hijau `"Baca Artikel"`.
7. **Split-Screen Testimoni Mahasiswa:**
   - Kiri: Foto _lifestyle_ mahasiswa/buah segar. Kanan: Kartu putih berisi kutipan testimoni mahasiswa + avatar & tombol navigasi panah kiri/kanan.
8. **Split-Screen CTA / Newsletter:**
   - Kiri: _Headline_ ajakan bergabung (_"Jangan lewatkan promo buah segar mingguan."_) + input email dengan tombol hijau `"Gabung"` menyatu di dalam kotak input + ikon media sosial. Kanan: Foto kolase buah segar.
9. **Dark Green Footer (`bg-green-950 text-white`):**
   - Kiri: Logo Fruitify, kontak, dan lokasi. Kanan: Kolom tautan rapi (`Tentang`, `Katalog Buah`, `Edukasi Gizi`, `Bantuan`).

---

## 5. Panduan Komponen UI & Standar Kelas Tailwind CSS

### A. Tombol (Buttons)

- **Primary Editorial Button:** `bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition`
- **Quick-Add Cart Button (Di Kartu Produk):** `w-10 h-10 rounded-xl bg-green-600 hover:bg-green-700 text-white flex items-center justify-center shadow-sm transition shrink-0`
- **Secondary / Outline Button:** `bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 transition`
- **Danger Button (Hapus CRUD):** `bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl px-4 py-2 transition`

### B. Inline Filter Bar & Input Form

- **Filter Select:** `bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition`
- **Input Form Standar:** `w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition`
- **Label Form:** `block text-sm font-medium text-gray-700 mb-1.5`

### C. Nested Product Card (Modul Katalog — Syahru)

- **Wrapper Card:** `bg-white border border-gray-200 rounded-2xl p-3.5 shadow-sm hover:shadow-md transition flex flex-col`
- **Image Frame (Nested):** `relative bg-gray-100 rounded-xl overflow-hidden aspect-[4/3] mb-4`
- **Floating Pill Badge (Di atas foto, kiri atas):** `absolute top-3 left-3 bg-white/95 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold text-green-700 shadow-sm`
- **Info & Action Row:** Gunakan `flex items-end justify-between gap-3` — Kiri berisi nama buah (`font-semibold text-gray-900`), harga (`text-lg font-bold text-gray-900`), dan info kecil berat/stok (`text-xs text-gray-500`); Kanan berisi **Quick-Add Cart Button**.

### D. Kartu & Halaman Artikel Edukasi (Modul Edukasi — Indratama)

- **Wrapper Card:** `bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition`
- **Badge Topik:** `inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700`
- **Detail Artikel:** Gunakan container bacaan yang lega (`max-w-3xl mx-auto`). Di bagian bawah artikel, wajib menampilkan seksi **"Rekomendasi Buah Terkait"** memakai komponen _Nested Product Card_ yang terhubung langsung ke tabel `fruits`.

### E. Badge Status Pesanan (Modul Transaksi — Farrel)

- **Menunggu Pembayaran (`pending`):** `bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-semibold`
- **Diproses / Dikirim (`diproses` / `dikirim`):** `bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold`
- **Selesai (`selesai`):** `bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold`
- **Dibatalkan (`dibatalkan`):** `bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold`

### F. Layout Dashboard Admin

- **Sidebar Tetap:** `w-64 bg-white border-r border-gray-200 min-h-screen` dengan _active menu_ `bg-green-50 text-green-700 font-semibold rounded-xl`.
- **Main Content Area:** `flex-1 bg-stone-50 p-6 lg:p-8`.

---

## 6. Alur Pengguna (User Flow)

### Alur Mahasiswa (Pelanggan)

1. Membuka **Beranda** $\rightarrow$ Langsung bisa mencari buah lewat _Inline Filter Bar_ di Hero, melihat buah pilihan, atau membaca sorotan artikel edukasi.
2. Menjelajahi **Katalog Buah** (filter kategori, kesegaran, harga) **atau** membaca **Halaman Edukasi Buah** lalu mengklik kartu rekomendasi buah terkait.
3. Klik tombol **Quick-Add Keranjang** _(jika belum login, diarahkan ke halaman Login/Register)_.
4. Membuka **Keranjang** $\rightarrow$ Atur jumlah $\rightarrow$ Klik **Checkout**.
5. Memantau status pembayaran & pengiriman di halaman **Riwayat Pesanan**.

### Alur Administrator

1. **Login** dengan akun Admin (diverifikasi oleh _Middleware_ hak akses).
2. Masuk ke **Dashboard Admin**.
3. Mengelola 3 modul utama secara terpusat:
   - **Produk & Kategori:** Tambah/edit/hapus buah, atur harga, stok, tingkat kesegaran, dan unggah foto.
   - **Artikel Edukasi:** Tulis/edit/hapus panduan gizi, tips memilih buah segar, dan tautkan produk buah terkait.
   - **Manajemen Pesanan:** Cek detail transaksi masuk, perbarui status pembayaran/pengiriman, atau batalkan pesanan.

---

## 7. Workflow Pengembangan Tim (Git, Laravel & Database)

### Strategi Branch Git (`github.com/fobvsy/fruitify`)

- `main` : Kode final yang stabil dan siap didemokan/dievaluasi dosen.
- `dev` : Branch integrasi bersama sebelum digabungkan ke `main`.
- `feat/auth-orders` : Branch pengerjaan **Farrel Fernanda Raditya**.
- `feat/products-catalog` : Branch pengerjaan **Syahru Romadhon**.
- `feat/education-articles` : Branch pengerjaan **Indratama Faturohim**.

### Standar Database (Kompatibel SQLite & MySQL)

- Selama pengembangan tim, dapat menggunakan **SQLite** (`DB_CONNECTION=sqlite`, `DB_FOREIGN_KEYS=true`) dengan file `database/database.sqlite` dimasukkan ke `.gitignore`.
- Gunakan tipe `$table->string(...)` sebagai pengganti `ENUM` pada _migration_ agar 100% kompatibel saat dijalankan di SQLite maupun dipindahkan ke MySQL.
- Urutan _migration_: `users` $\rightarrow$ `categories` $\rightarrow$ `fruits` $\rightarrow$ `education_articles` $\rightarrow$ `carts` $\rightarrow$ `orders` $\rightarrow$ `order_items`.

### Tahapan Pengerjaan (4 Fase)

1. **Fase 1 — Pondasi & Setup Awal**
   - **Farrel:** Inisialisasi Laravel + Tailwind CSS, konfigurasi Auth (Login/Register), _Middleware_ Admin & Mahasiswa, serta membuat _base layout_ Blade (Navbar, Dark Green Footer, Sidebar Admin) sesuai dokumen ini, lalu _merge_ ke `dev`.
   - **Syahru:** Membuat _migration_ & _model_ `categories` dan `fruits` lalu segera _merge_ ke `dev` agar dapat direlasikan oleh modul lain.
2. **Fase 2 — Pengembangan CRUD Paralel**
   - Semua anggota menarik pembaruan terbaru (`git pull origin dev`) ke branch masing-masing, lalu mengerjakan CRUD, validasi, dan tampilan Blade sesuai modul:
     - **Syahru:** CRUD Kategori & Produk Buah, unggah foto, _Inline Filter Bar_ & _Nested Product Card_.
     - **Indratama:** Tabel `education_articles`, CRUD Artikel Edukasi (Admin), _Editorial Banner_ & halaman edukasi publik.
     - **Farrel:** Tabel `carts`, `orders`, `order_items`, CRUD Keranjang, Checkout, Riwayat & Manajemen Status Pesanan.
3. **Fase 3 — Integrasi Antar-Modul**
   - Menghubungkan tombol _Quick-Add Keranjang_ pada katalog & _floating card_ Hero (Syahru) dengan keranjang belanja (Farrel).
   - Menghubungkan artikel edukasi (Indratama) dengan rekomendasi produk buah (Syahru).
   - Menyatukan seluruh navigasi CRUD ke dalam Dashboard Admin.
4. **Fase 4 — Seeding, Testing & Final Merge**
   - Membuat _Database Seeder_ (akun Admin, akun Mahasiswa, data buah, dan artikel edukasi).
   - Pengujian alur lengkap (_end-to-end_) di branch `dev`, kemudian _Pull Request_ ke `main`.
