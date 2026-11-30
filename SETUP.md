# Panduan Setup Project (SIMANTEN BBPMP)

Panduan ini menjelaskan langkah-langkah menjalankan aplikasi Laravel **SIMANTEN BBPMP** setelah melakukan `git clone` / `git pull` dari GitHub, menggunakan file SQL database yang sudah disediakan.

## 1. Prasyarat

Pastikan perangkat sudah terpasang:
- **PHP >= 8.2** dengan ekstensi aktif: `pdo_mysql`, `mbstring`, `gd`, `zip`, `fileinfo`, `openssl`, `xml`
- **Composer**
- **MySQL / MariaDB** (misalnya via Laragon, XAMPP, atau MySQL standalone)
- **Git**
- **Node.js & npm** (opsional, hanya jika ingin build ulang aset Vite)

## 2. Clone Repository

```bash
git clone https://github.com/hilwan1/simanten-bbpmp.git
cd simanten-bbpmp
```

Jika sudah pernah clone, cukup ambil pembaruan terbaru:

```bash
git pull origin main
```

## 3. Install Dependensi

```bash
composer install
```

*(Opsional)* Jika ingin menjalankan atau mem-build aset Vite:

```bash
npm install
npm run build
```

## 4. Konfigurasi File `.env`

Salin `.env.example` menjadi `.env`:

- **Windows (PowerShell / CMD):**
  ```powershell
  copy .env.example .env
  ```
- **Git Bash / Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

Generate application key Laravel:

```bash
php artisan key:generate
```

Buka file `.env` dan sesuaikan bagian berikut:

1. **Database MySQL:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bbpmp_bmn
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Isi `DB_PASSWORD` sesuai konfigurasi MySQL lokal Anda.)*

2. **Email / OTP Reset Password:**
   - Untuk kirim email sungguhan via Gmail SMTP, isi `MAIL_USERNAME`, `MAIL_PASSWORD` (gunakan Google App Password), dan `MAIL_FROM_ADDRESS`.
   - Untuk uji coba lokal tanpa SMTP, ubah:
     ```env
     MAIL_MAILER=log
     ```
     Email OTP akan tercatat di `storage/logs/laravel.log`.

## 5. Setup Database (Import File SQL)

Karena database menggunakan file `.sql` yang sudah disediakan, **tidak perlu menjalankan `php artisan migrate`** jika seluruh tabel dan data awal berasal dari file `.sql` tersebut.

1. Buat database kosong baru di MySQL bernama `bbpmp_bmn` (atau sesuaikan dengan `DB_DATABASE` di `.env`).
2. Import file `.sql`:
   - **Via phpMyAdmin:** Pilih database `bbpmp_bmn` -> tab **Import** -> pilih file `.sql` -> klik **Go / Kirim**.
   - **Via Terminal / MySQL CLI:**
     ```bash
     mysql -u root -p bbpmp_bmn < path/ke/file.sql
     ```

## 6. Storage Link & Bersihkan Cache

```bash
php artisan storage:link
php artisan optimize:clear
```

## 7. Menjalankan Aplikasi

Jalankan server pengembangan Laravel:

```bash
php artisan serve
```

Akses aplikasi di browser:
- **Halaman Utama (Publik):** `http://127.0.0.1:8000`
- **Login:** `http://127.0.0.1:8000/login`
- **Registrasi Admin (jika belum ada akun admin):** `http://127.0.0.1:8000/admin-register`

## 8. Troubleshooting Singkat

- **Error saat export Excel atau PDF:** Pastikan ekstensi PHP `gd` dan `zip` aktif di file `php.ini`, lalu restart terminal/web server.
- **Browser otomatis redirect ke `https://` saat di localhost:** Pastikan di `.env` nilai `APP_ENV=local` dan `FORCE_HTTPS=false`, lalu jalankan `php artisan config:clear`.
- **OTP / email gagal terkirim:** Gunakan Google App Password pada `MAIL_PASSWORD`, atau ganti `MAIL_MAILER=log` untuk melihat isi OTP di `storage/logs/laravel.log`.
- **Halaman atau style terlihat usang setelah `git pull`:** Jalankan `php artisan optimize:clear` dan hard refresh browser (`Ctrl+F5`).
