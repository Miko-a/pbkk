# TIKETIN — Aplikasi Pemesanan Tiket Online

Aplikasi web pemesanan tiket acara berbasis **CodeIgniter 4.7**, **MySQL/MariaDB**, dan **Bootstrap 5**,
dibuat mengikuti dokumen `PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf`.

Customer mencari acara, memesan tiket, membayar, lalu mendapat e-ticket ber-QR Code. Admin, Organizer, dan
Ticket Officer mengelola acara, memverifikasi pembayaran, melakukan check-in, dan melihat laporan.

<img width="386" height="741" alt="image" src="https://github.com/user-attachments/assets/4c542790-1e90-43f9-819b-d85bd83d0934" />

<br>
<br>
Demo website (Klik video / Link): 

[![Video demo tiketin](https://img.youtube.com/vi/nohDcrjexGU/hqdefault.jpg)](https://youtu.be/nohDcrjexGU)
> https://youtu.be/nohDcrjexGU

## Fitur

| Area | Isi |
|---|---|
| Autentikasi & RBAC | Registrasi, login, logout, lupa/reset password, 4 role (`admin`, `organizer`, `officer`, `customer`), aktif/nonaktif akun |
| Acara | CRUD, upload poster (validasi MIME nyata + nama acak), kategori acara, publikasi, arsip, pencarian & filter |
| Tiket | Kategori tiket (harga, kuota, periode jual, batas per pesanan), sisa stok otomatis |
| Pemesanan | Checkout 2 langkah, data peserta, **reservasi stok atomik**, batas bayar 15 menit, kedaluwarsa otomatis |
| Pembayaran | VA / QRIS / e-wallet / transfer, **webhook ber-signature HMAC**, idempoten, verifikasi manual, bukti transaksi (HTML/PDF) |
| E-ticket | Kode tiket unik, **QR berisi token acak 256-bit**, PDF, kirim email (opsional) |
| Check-in | Scan kamera / input manual, **check-in atomik** (anti dobel), riwayat & rekap kehadiran |
| Laporan | 7 jenis laporan: tampil di web, unduh **PDF** dan **Excel (XLSX)** |
| Dashboard | Statistik + grafik untuk Admin/Organizer, ringkasan untuk Customer |

## Prasyarat

- PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `mysqli`, `curl`, `zip`, `dom`, `xml` (ekstensi **GD tidak diperlukan**)
- MySQL / MariaDB 10.2+ (XAMPP sudah cukup), Composer

## Instalasi

```bash
composer install

# 1. Buat database kosong
#    mysql -uroot -e "CREATE DATABASE tiketin CHARACTER SET utf8mb4"

# 2. Konfigurasi: salin env -> .env (jika belum ada) lalu isi bagian DATABASE dan TIKETIN
#    database.default.hostname = localhost
#    database.default.database = tiketin
#    database.default.username = root
#    database.default.password =
#    database.default.DBDriver = MySQLi
#    app.baseURL = 'http://localhost:8000/'
#    tiketin.gatewaySecret = '<string acak panjang>'     # php -r "echo bin2hex(random_bytes(24));"

php spark migrate                    # 13 tabel PRD bagian 8
php spark db:seed DatabaseSeeder     # 4 role + akun admin
php spark db:seed DemoSeeder         # (opsional) kategori, akun tiap role, 5 acara demo
php spark serve --port 8000          # http://localhost:8000  (port harus sama dengan app.baseURL)
```

### Akun

| Role | Email | Password | Dibuat oleh |
|---|---|---|---|
| Admin | `admin@tiketin.test` | `Admin12345!` | `DatabaseSeeder` |
| Organizer | `organizer@tiketin.test` | `Demo12345!` | `DemoSeeder` |
| Ticket Officer | `officer@tiketin.test` | `Demo12345!` | `DemoSeeder` |
| Customer | `customer@tiketin.test` | `Demo12345!` | `DemoSeeder` |

> Password admin bisa diatur lewat `.env` (`seed.adminEmail`, `seed.adminPassword`) sebelum menjalankan seeder.
> **Ganti semua password default sebelum dipakai di luar lokal.**

## Alur uji cepat (UAT)

1. Daftar sebagai customer → login → buka sebuah acara → pilih tiket → **Pesan Sekarang**.
2. Isi nama peserta → **Buat Pesanan** → pilih metode → **Bayar**.
3. Di halaman pembayaran klik **Simulasikan Bayar Berhasil** (mode sandbox) → status menjadi **Lunas**, e-ticket terbit.
4. Buka **Tiket Saya** → QR Code & unduh PDF.
5. Login sebagai `officer@tiketin.test` → **Scan Tiket** → ketik kode tiket (atau scan QR) → check-in berhasil;
   ulangi → **ditolak** (sudah digunakan).
6. Login sebagai admin → Dashboard, Laporan (PDF/Excel), Pengguna, Kategori Acara.

## Pembayaran & webhook

Gateway disimulasikan (`tiketin.sandbox = true`). Tombol sandbox mengirim callback bertanda tangan ke logika yang
sama dengan endpoint produksi `POST /webhooks/payment`:

```
Header : X-Signature: hex( HMAC-SHA256( body_mentah, tiketin.gatewaySecret ) )
Body   : {"gateway_event_id":"evt_1","order_id":"<kode booking>","payment_reference":"PAY-...",
          "status":"paid|failed|expired","amount":105000,"timestamp":<unix>}
```

Aturan (PRD 11.5): signature wajib valid → referensi, order, dan **nominal** harus cocok → timestamp maksimal 5 menit
(anti-replay) → `gateway_event_id` hanya diproses sekali (idempoten) → semua callback, termasuk yang ditolak, dicatat di
`payment_logs`. Pembayaran yang terlambat (booking sudah kedaluwarsa) akan memesan ulang stok bila masih ada; jika
stok sudah habis, pembayaran ditandai `refunded` (perlu dikembalikan) dan **tidak** menerbitkan tiket.

Untuk produksi: set `tiketin.sandbox = false`, ganti `tiketin.gatewaySecret`, dan sesuaikan
`PaymentService::handleCallback()` dengan format/signature penyedia gateway yang dipilih.

## Tugas terjadwal (kedaluwarsa booking)

Booking yang lewat batas waktu juga dibersihkan secara "lazy" saat halaman dibuka. Untuk pembersihan berkala:

```bash
php spark tiketin:expire-bookings          # jadwalkan tiap menit (cron / Windows Task Scheduler)
```

## Email (opsional)

Isi konfigurasi `email.*` di `.env` (SMTP) lalu set `tiketin.emailEnabled = true`. Tanpa itu, tombol "Kirim ke email"
menampilkan pesan bahwa email belum dikonfigurasi (unduh PDF tetap tersedia). Di mode `development`, tautan
reset password ditampilkan langsung di layar bila email belum dikonfigurasi.

## Pengujian

```bash
# Buat database uji sekali (skema perlu MySQL/MariaDB, bukan SQLite)
mysql -uroot -e "CREATE DATABASE tiketin_test CHARACTER SET utf8mb4"

vendor/bin/phpunit            # 52 tes: unit (stok, harga, helper, token) + integrasi (booking, callback, check-in)
```

Koneksi database uji ada di `app/Config/Database.php` (`$tests`) dan bisa ditimpa lewat `.env`
(`database.tests.hostname`, `.database`, `.username`, `.password`).

Selain PHPUnit, alur utama sudah diverifikasi lewat HTTP nyata (registrasi → pesan → bayar → webhook → e-ticket →
check-in → laporan, termasuk uji CSRF, otorisasi lintas-role, IDOR, signature/replay webhook, upload berbahaya, dan XSS)
dan **uji konkurensi proses paralel** (14 pemesan berebut kuota 3 → tepat 3 berhasil; 12 callback bersamaan → 1 pembayaran
& 1 tiket; 10 check-in bersamaan → tepat 1 berhasil).

## Desain antarmuka

Gaya visual: **"tiket cetak"**. Latar abu-biru + tinta navy + cap merah bata + mustard, font serif (Fraunces) untuk judul,
font mono (IBM Plex Mono) untuk kode dan label, tekstur kertas halus, bayangan keras ala cetakan, dan komponen tiket fisik
(garis sobekan, lubang perforasi, cap "LUNAS"/"DIPAKAI", nomor seri, QR Code, barcode hias, sisi belakang berisi syarat masuk).
Gerak hanya sebagai aksen (pita berjalan, tiket yang miring mengikuti kursor, cap yang "dicap", angka menghitung naik) dan
**otomatis mati** bila pengguna mengaktifkan pengaturan *reduce motion*.

> **Catatan terhadap PRD 9.1:** Latar halaman memakai `#F1F5F9` sesuai PRD, dengan permukaan kartu putih dan garis abu-biru.
> Biru merek `#123B72` dan amber tetap menjadi warna utama. Barcode pada tiket hanya hiasan;
> kredensial masuk yang sah adalah QR Code.

## Aset front-end (lokal)

Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4.3, html5-qrcode 2.3.8, serta font Poppins, IBM Plex Mono, dan Fraunces
dipasang lokal di `public/assets/vendor` dan `public/assets/fonts`. Aplikasi **berjalan penuh tanpa internet** (diuji dengan
memblokir semua permintaan ke luar `localhost`). Versi, lisensi, dan checksum tiap berkas ada di `public/assets/vendor/README.md`.
Pemindai QR lewat kamera tetap butuh HTTPS atau `localhost`.

## Struktur

```
app/
  Config/            Routes, Filters (alias auth & role), Tiketin (konfigurasi aplikasi)
  Controllers/       Auth, Event, Ticket, Booking, Payment, ETicket, Validation, Report, Dashboard, User, Category, Profile
  Services/          BookingService, PaymentService, TicketService, QRCodeService, ReportService, PdfService  <- logika bisnis
  Filters/           AuthFilter, RoleFilter (RBAC)
  Models/            13 model (satu per tabel)
  Database/          Migrations (13 tabel), Seeds (Role, Admin, Demo)
  Commands/          tiketin:expire-bookings
  Views/             layouts, partials, admin, customer, officer, pdf, auth
public/assets/       css/app.css (design system), js/app.js
public/uploads/      poster (eksekusi PHP dinonaktifkan via .htaccess)
tests/               unit/, database/, _support/
```

## Keamanan (ringkas)

Password di-hash (bcrypt) • CSRF aktif untuk semua form (kecuali webhook, yang memakai signature) • sesi diregenerasi saat login •
throttling login • validasi sisi server di semua input • query berparameter • output di-`esc()` (XSS) • otorisasi berbasis
role **dan** kepemilikan data (organizer hanya acaranya; customer hanya miliknya) • upload poster: cek MIME nyata, batas 2 MB,
nama acak, eksekusi PHP dimatikan • token QR acak 256-bit & check-in atomik • stok dijaga transaksi + `SELECT ... FOR UPDATE` •
satu pembayaran sukses per booking dipaksa oleh unique index database • header keamanan (`X-Frame-Options`, `nosniff`, dll.).

Produksi: gunakan **HTTPS** (`app.forceGlobalSecureRequests = true`), `CI_ENVIRONMENT = production`, `tiketin.sandbox = false`,
dan arahkan web server ke folder `public/`.

## Belum dikerjakan

- Halaman *Settings* admin (profil & konfigurasi aplikasi dari UI) — konfigurasi saat ini lewat `.env`.
- Integrasi payment gateway sungguhan (saat ini simulasi dengan kontrak webhook yang sama).
- Fitur "Future Development" PRD bagian 15.2 (voucher, refund otomatis, seating plan, dll.).
