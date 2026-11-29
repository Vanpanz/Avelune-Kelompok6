# Avelune Resort

Avelune Resort adalah aplikasi web reservasi penginapan yang membantu calon tamu mengeksplorasi akomodasi, mengetahui fasilitas resort, dan membuat pemesanan secara mandiri. Aplikasi ini menggabungkan tampilan bertema alam dan kemewahan dengan alur autentikasi, reservasi, serta pengelolaan data yang terstruktur.

## Masalah dan Solusi

Calon tamu sering kesulitan menemukan informasi kamar, fasilitas, serta status reservasi dalam satu platform. Avelune menyediakan satu antarmuka untuk:

- menjelajahi kamar dan fasilitas resort;
- memilih informasi pemesanan dalam proses reservasi;
- mengelola akun dan riwayat reservasi;
- membantu administrator memantau, mengubah, membatalkan, dan menghapus pemesanan;
- mengelola data kamar beserta status ketersediaannya.

## Fitur Utama

### Untuk Tamu

- Registrasi dan login dengan email serta password.
- Login menggunakan akun Google ketika integrasi Google OAuth telah dikonfigurasi.
- Melihat halaman beranda, tentang resort, akomodasi, dan daftar fasilitas.
- Melihat detail fasilitas resort.
- Membuat reservasi yang terhubung dengan akun yang sedang login.
- Melihat daftar reservasi pada profil pengguna.
- Membatalkan reservasi yang masih berstatus `pending`.
- Logout dari sesi aplikasi.

### Untuk Administrator

- Dashboard daftar pemesanan aktif.
- Melihat dan mengubah detail pemesanan.
- Menghapus pemesanan.
- Melihat daftar reservasi yang dibatalkan.
- Membuat, melihat, mengubah, dan menghapus data kamar.
- Mengelola nomor kamar, nama suite, kapasitas tamu, dan status kamar.
- Mengakses fitur admin melalui otorisasi khusus berdasarkan role pengguna.

## Teknologi

| Kategori | Teknologi |
| --- | --- |
| Backend | PHP 8.3, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, JavaScript, Vite |
| Database | SQLite secara default; MySQL dapat digunakan |
| Autentikasi | Laravel Auth dan Laravel Socialite |
| Pengujian | Pest PHP |
| Desain UI/UX | Figma |
| Paket manager | Composer dan npm |

## Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/       # Logika halaman, reservasi, autentikasi, dan admin
│   └── Requests/          # Validasi formulir
└── Models/                # Model User, Room, dan Reservation

database/
├── migrations/            # Skema database
├── factories/             # Data pengujian
└── seeders/               # Seeder kamar dan akun demo

resources/views/
├── Admin/                 # Tampilan dashboard admin
├── User/                  # Tampilan area pengguna
└── components/            # Navbar dan footer reusable

routes/web.php             # Definisi routing aplikasi
tests/                     # Pengujian aplikasi dengan Pest
```

## Relasi Data

- `User` memiliki banyak `Reservation`.
- `Reservation` dimiliki oleh satu `User`.
- `Room` menyimpan nomor kamar, nama suite, kapasitas tamu, dan status.
- Reservasi menyimpan data tamu, kontak, kamar, tanggal check-in/check-out, jumlah tamu, catatan, dan status.

## Persyaratan Sistem

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- SQLite atau MySQL
- Ekstensi PHP yang dibutuhkan Laravel

## Instalasi dan Konfigurasi

### 1. Clone repository

```bash
git clone https://github.com/Vanpanz/Avelune-Kelompok6.git
cd Avelune-Kelompok6
```

### 2. Instal dependensi

```bash
composer install
npm install
```

### 3. Siapkan environment

Salin file `.env.example` menjadi `.env`, lalu hasilkan application key:

```bash
copy .env.example .env
php artisan key:generate
```

Secara bawaan, proyek dikonfigurasi memakai SQLite. Pastikan database SQLite tersedia:

```bash
type nul > database\database.sqlite
```

Alternatifnya, gunakan MySQL dengan mengubah pengaturan `DB_*` pada `.env`, misalnya `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

### 4. Migrasi dan seeder

```bash
php artisan migrate
php artisan db:seed
```

Seeder bawaan membuat data kamar contoh. Untuk membuat akun demo, tambahkan nilai berikut pada `.env` lalu jalankan seeder khusus:

```dotenv
DEMO_USER_NAME="Demo User"
DEMO_USER_EMAIL="user@example.com"
DEMO_USER_PASSWORD="password-demo"
DEMO_ADMIN_NAME="Demo Admin"
DEMO_ADMIN_EMAIL="admin@example.com"
DEMO_ADMIN_PASSWORD="password-demo"
```

```bash
php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=DemoAccountSeeder
```

### 5. Konfigurasi Google OAuth (opsional)

Tambahkan kredensial Google pada `.env`:

```dotenv
GOOGLE_CLIENT_ID="client-id-google"
GOOGLE_CLIENT_SECRET="client-secret-google"
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

Pastikan URI callback Google tercantum pada Google Cloud Console.

### 6. Jalankan aplikasi

```bash
npm run dev
php artisan serve
```

Buka `http://localhost:8000`.

Untuk menjalankan server aplikasi, antrean, dan Vite sekaligus dengan satu perintah:

```bash
composer run dev
```

## Penggunaan

1. Daftar akun atau login melalui halaman Login.
2. Jelajahi halaman Akomodasi, Fasilitas, dan Tentang Kami.
3. Buka halaman Reservasi dan lengkapi data pemesanan.
4. Lihat reservasi pada halaman Profil.
5. Batalkan reservasi yang masih berstatus pending bila diperlukan.
6. Admin dapat masuk dengan akun ber-role admin untuk mengelola pemesanan dan kamar.

## Pengujian

Jalankan pengujian aplikasi dengan:

```bash
php artisan test
```

## Kualitas dan Konvensi

- Menyusun aplikasi sesuai struktur MVC Laravel.
- Menggunakan Form Request untuk validasi input.
- Menggunakan route model binding pada data reservasi dan kamar.
- Membatasi fitur admin melalui Gate dan middleware autentikasi/otorisasi.
- Membatasi request login dan login Google menggunakan throttling.
- Menggunakan Blade components dan layout reusable untuk navigasi dan footer.
- Menggunakan Tailwind CSS untuk tampilan responsif.
- Mengikuti naming convention Laravel untuk model, controller, route, fungsi, dan tabel.

## Kontribusi

1. Buat branch baru dari `main`.
2. Buat perubahan pada branch tersebut.
3. Jalankan pengujian sebelum membuka Pull Request.
4. Gunakan pesan commit yang jelas dan deskriptif.
5. Buat Pull Request ke branch `main` untuk ditinjau.

## Tim Pengembang

- Cherrilyn Angelica Patrizia - UI/UX Design dan Frontend
- Evan Fernando Fransiskus - UI/UX Design dan Frontend
- Kaneisha Elliora - UI/UX Design, Frontend, dan Backend
- Lionel Cristyan - UI/UX Design dan Backend

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE) untuk detail lengkap.
