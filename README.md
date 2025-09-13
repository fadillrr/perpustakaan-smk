# Sistem Informasi Perpustakaan Digital SMK

Aplikasi web untuk manajemen perpustakaan sekolah (SMK) yang dibangun menggunakan Laravel dan Filament. Aplikasi ini memiliki dua hak akses: Admin (Pustakawan) dan Anggota (Siswa/Guru).

![Tampilan Login Admin](.github/images/admin-login.png)
![Tampilan Dashboard Admin](.github/images/admin-dashboard.png)
![Tampilan Login User](.github/images/user-login.png)
![Tampilan Dashboard User](.github/images/dashboard-user.png)

## Fitur Utama

-   **Panel Admin Profesional**
    -   Dashboard dengan statistik (total buku, anggota, peminjaman).
    -   Manajemen CRUD (Create, Read, Update, Delete) untuk Buku, Kategori, Anggota, dan Transaksi Peminjaman.
    -   Sistem login terpisah dan aman untuk admin.

-   **Halaman Anggota**
    -   Halaman login custom yang menarik.
    -   Dashboard personal yang menampilkan daftar buku yang sedang dipinjam.
    -   Katalog buku lengkap dengan fitur pencarian.
    -   Pemisahan hak akses yang jelas antara admin dan anggota.

## Teknologi yang Digunakan

-   **Backend**: PHP, Laravel 10
-   **Admin Panel**: Filament 3
-   **Frontend**: Blade, Tailwind CSS, Vite
-   **Database**: MySQL

## Cara Instalasi Lokal

1.  Clone repository ini:
    ```bash
    git clone [https://github.com/NAMA_ANDA/perpustakaan-smk.git](https://github.com/NAMA_ANDA/perpustakaan-smk.git)
    ```
2.  Masuk ke direktori proyek dan install dependensi:
    ```bash
    cd perpustakaan-smk
    composer install
    npm install
    ```
3.  Salin file `.env` dan generate application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4.  Konfigurasi database Anda di file `.env`.
5.  Jalankan migrasi dan seeder untuk mengisi data awal:
    ```bash
    php artisan migrate:fresh --seed
    ```
6.  Jalankan server:
    ```bash
    php artisan serve
    npm run dev
    ```
