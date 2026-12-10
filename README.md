# Sistem Portal Akademik & E-Perpustakaan Kampus

Aplikasi web berbasis Laravel yang dilengkapi fitur autentikasi (registrasi, login, logout) serta pembatasan hak akses pengguna berdasarkan role (otorisasi).

- **Nama:** Nayla Faiza Thoril
- **NIM:** 231011403360

## Cara Menjalankan Proyek
1. Jalankan perintah `composer install` di terminal
2. Salin file `.env.example` menjadi `.env`, lalu atur koneksi database
3. Jalankan `php artisan key:generate` dan `php artisan migrate`
4. Jalankan server lokal dengan `php artisan serve`