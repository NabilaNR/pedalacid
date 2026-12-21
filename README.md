# PEDALACID store (Laravel)

Toko online konsep untuk brand apparel sepeda PEDALACID, dibangun ulang dari artifact satu-halaman menjadi aplikasi **Laravel murni**: Blade, Eloquent, session, dan auth bawaan Laravel. Tidak memakai React/Vue/Vite/Tailwind; CSS dan JS biasa ada di `public/`.

## Database: PostgreSQL

Aplikasi memakai PostgreSQL (`DB_CONNECTION=pgsql` di `.env`, database `pedalacid`, user `postgres`). Siapkan database dengan salah satu cara:

```bash
# A. impor file SQL (skema + produk + konten), butuh psql 16.10 atau lebih baru
createdb -U postgres pedalacid
psql -U postgres -d pedalacid -f database/pedalacid_postgres.sql

# B. atau lewat Laravel
createdb -U postgres pedalacid
php artisan migrate --seed
```

## Menjalankan

```bash
composer install
cp .env.example .env        # lewati jika .env sudah ada
php artisan key:generate
php artisan serve
```

Buka http://127.0.0.1:8000. Tes: `php artisan test`.

## CMS admin (/admin)

Buat akun admin (atau jadikan akun yang sudah ada sebagai admin):

```bash
php artisan admin:create email@anda.com
```

Lalu masuk di http://127.0.0.1:8000/admin. Pelanggan biasa tidak bisa membuka CMS.

| Menu | Isi |
| --- | --- |
| Dashboard | total penjualan, penjualan 30 hari, pesanan yang perlu diproses, produk terlaris, pesanan terbaru |
| Orders | cari & filter per status, detail pesanan, ubah status (Processing, Shipped, Delivered, Cancelled); status terlihat oleh pelanggan |
| Products | tambah, edit, hapus; harga, kategori, koleksi, tipe ilustrasi, warna, ukuran, label New/Best seller, urutan |
| Customers | daftar akun, jumlah pesanan, total belanja, riwayat & wishlist per pelanggan |
| Newsletter | daftar pendaftar, hapus, ekspor CSV |
| Journal | tulis, edit, draft/publish, hapus artikel |
| Rides | jadwal ride (kota, tanggal, titik start, jarak), tampil/sembunyikan, jumlah pendaftar |
| Help pages | edit halaman About, Contact, Shipping, Size guide, FAQ, Privacy, Terms (HTML), buat halaman baru |
| Homepage & shipping | teks banner hero, pesan announcement bar, teks statement, batas gratis ongkir, ongkir reguler & express |

## Fitur toko

| Fitur | Implementasi |
| --- | --- |
| Katalog 23 produk, filter kategori/ukuran/warna, urutan | `ShopController`, query string `?cat[]=&size[]=&color[]=&sort=` |
| Men, Women, Accessories, Koleksi, "Shop by conditions" | rute `/men`, `/women`, `/collections/{key}`, `/conditions/{key}` |
| Halaman produk, quick view, galeri per warna, ukuran habis | `ProductController`, `partials/product-form` |
| Ilustrasi produk & scene SVG | `App\Support\Art` (dirender di server) |
| Bag | session, `App\Support\Cart` |
| Checkout & riwayat pesanan | tabel `orders`, `order_items` |
| Wishlist | session untuk tamu, tabel `wishlist_items` untuk akun |
| Akun (daftar, masuk, profil) | auth Laravel; wishlist, ride, dan pesanan tamu pindah ke akun saat masuk |
| Ride komunitas, newsletter, jurnal, halaman bantuan | tabel `rides`, `ride_signups`, `newsletter_subscribers`, `articles`, `pages` |

Data tetap (warna, kategori, koleksi, kondisi, spesifikasi) ada di `config/store.php`. Produk, pesanan, jurnal, ride, halaman bantuan, dan pengaturan disimpan di database dan dikelola lewat CMS. Isi awalnya dari `ProductSeeder` dan `ContentSeeder`.

Semua aksi berupa form biasa sehingga tetap jalan tanpa JavaScript; `public/js/app.js` menambahkan drawer, modal, pencarian langsung, dan update bag tanpa reload.

Produk, harga, dan gambar adalah contoh. Checkout tidak memproses pembayaran.
