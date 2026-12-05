# ShopEase – Online Store (CodeIgniter 4)

Implementasi studi kasus **ShopEase** (Web Framework) dengan CodeIgniter 4.7, MySQL/MariaDB, Bootstrap 5, dan Chart.js. Kode program ada di: https://github.com/Miko-a/pbkk/tree/main/shopease

Video Demo (klik gambar / link):

[![Video demo ShopEase](https://img.youtube.com/vi/a7ZdmvEjCqE/maxresdefault.jpg)](https://youtu.be/a7ZdmvEjCqE)
> https://youtu.be/a7ZdmvEjCqE

## Menjalankan

1. Nyalakan MySQL (XAMPP), lalu buat database:
   ```sql
   CREATE DATABASE db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
2. Salin `env` menjadi `.env` bila belum ada, lalu sesuaikan bagian **KONFIGURASI SHOPEASE** (nama database, user, password, `app.baseURL`).
3. Buat tabel dan data awal:
   ```bash
   composer install          # bila folder vendor belum ada
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   Sebagai alternatif, impor `database/db_shopease.sql` lewat phpMyAdmin. Seeder tetap disarankan karena seeder juga membuat file gambar produk dan contoh bukti transfer.
4. Jalankan server: `php spark serve --port 8084`, lalu buka http://localhost:8084
   (port 8080 sering diblokir Windows; bila memakai port lain, ubah juga `app.baseURL`).

### Akun demo

| Role | Email | Password |
|---|---|---|
| Administrator | admin@shopease.test | admin123 |
| Operator Toko | operator@shopease.test | operator123 |
| Customer | budi@shopease.test, siti@shopease.test, andi@shopease.test | customer123 |

## Fitur

**Customer**: registrasi/login, homepage (banner, kategori, produk terlaris & terbaru), katalog (pencarian, filter kategori & harga, urutan harga, pagination), detail produk, keranjang (database `carts`/`cart_items`), buku alamat, checkout (pilih alamat + kurir), riwayat & detail pesanan, unggah bukti transfer, batal pesanan, konfirmasi pesanan diterima.

**Administrator** (`/admin`): dashboard + grafik Chart.js, CRUD kategori, CRUD produk + upload foto, stok, data pelanggan (aktif/nonaktif), pesanan, verifikasi pembayaran (terima/tolak), pengiriman (kurir, resi, status), laporan penjualan per periode & status (bisa dicetak).

**Operator Toko** (`/admin`): dashboard, pesanan, pengiriman, dan pembaruan stok. Menu khusus admin ditolak oleh filter di sisi server.

## Aturan bisnis

- **Kebijakan stok: stok dikurangi saat checkout** (pesanan dibuat). Stok dikembalikan bila pesanan dibatalkan (oleh customer sebelum membayar, atau oleh admin sebelum dikirim).
- Pembuatan pesanan berjalan dalam satu *database transaction* (`OrderModel::place`): baris produk dikunci (`SELECT ... FOR UPDATE`), stok divalidasi, total dihitung ulang dari harga di database (total dari browser diabaikan), lalu `orders`, `order_items` (snapshot nama & harga), dan `shipments` disimpan. Jika satu langkah gagal, semuanya di-rollback.
- Kolom `stock` bertipe `INT UNSIGNED` dan pengurangan memakai `WHERE stock >= qty`, sehingga stok tidak pernah negatif.
- Alur status pesanan: `Menunggu Pembayaran → Menunggu Verifikasi → Diproses → Dikirim → Selesai` (atau `Dibatalkan`). Jika pembayaran ditolak, pesanan kembali ke *Menunggu Pembayaran* dan customer dapat mengunggah bukti baru.
- Hanya administrator yang dapat memverifikasi pembayaran. Nomor resi wajib diisi sebelum status *Dikirim*.
- Produk yang pernah dipesan tidak dihapus, melainkan dinonaktifkan. Kategori yang masih dipakai produk tidak bisa dihapus.
- Upload divalidasi berdasarkan ukuran (maks. 2 MB), ekstensi, MIME type, dan isi gambar; nama file dibuat sistem. Bukti transfer disimpan di `writable/uploads/payments` (di luar `public`) dan hanya bisa dilihat pemilik pesanan, admin, atau operator.
- Keamanan dasar: CSRF aktif global, password di-hash (`password_hash`), session ID diganti saat login, output di-escape (`esc()`), dan akses dibatasi `AuthFilter` per role.

Pengaturan toko (tarif kurir, rekening tujuan, ukuran upload) ada di `app/Config/Shop.php`.

## Struktur penting

```
app/
├── Config/Routes.php, Shop.php, Filters.php (alias 'auth', CSRF global)
├── Controllers/        Home, Auth, Product, Cart, Checkout, Order, Address
│   └── Admin/          Dashboard, Category, Product, Stock, Customer, Order, Payment, Shipment, Report
├── Models/             User, Category, Product, Cart, CartItem, Address, Order, OrderItem, Payment, Shipment
├── Filters/AuthFilter.php
├── Helpers/app_helper.php
├── Database/Migrations (10 tabel) & Seeds/DatabaseSeeder.php
└── Views/              layouts/, frontend/, auth/, admin/, partials/
public/uploads/products/  foto produk
database/db_shopease.sql  dump database + data awal
```
