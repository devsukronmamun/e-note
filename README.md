<h1 align="center">Note App</h1>

<p align="center">
Aplikasi web sederhana untuk membuat dan berbagi catatan, dibangun dengan Laravel, Vue.js, dan Inertia.js.
</p>

## Fitur Utama

- **Autentikasi Pengguna**: Sistem registrasi dan login yang aman menggunakan Laravel Breeze & Sanctum.
- **Manajemen Catatan**: Pengguna dapat membuat, melihat, memperbarui, dan menghapus catatan pribadi mereka.
- **Catatan Publik**: Opsi untuk membuat catatan yang dapat dilihat oleh siapa saja.
- **Berbagi Catatan**: Berbagi catatan pribadi dengan pengguna lain secara spesifik melalui alamat email mereka.
- **Komentar**: Pengguna dapat berdiskusi dengan menambahkan komentar pada sebuah catatan.
- **Pencarian**: Fungsionalitas pencarian untuk menemukan catatan dengan mudah.

## Teknologi yang Digunakan
### Backend
- **PHP 8.3**
- **Laravel 12**
- **PostgreSQL 15** (Database)
- **Redis 7** (Cache)

### Frontend
- **Vue.js 3**
- **Inertia.js**
- **Tailwind CSS**
- **Vite** (Build Tool)

### Lingkungan Pengembangan
- **Docker**
- **Docker Compose**

## Diagram Alur Database (ERD)
Diagram berikut mengilustrasikan hubungan antar tabel utama dalam database.

![ERD](public/erd.svg)

## Diagram Alur Aplikasi
Diagram ini menjelaskan alur interaksi pengguna secara umum di dalam aplikasi.

![ERD](public/flowchart.svg)

## Prasyarat
Pastikan Anda telah menginstal perangkat lunak berikut di mesin lokal Anda:
- [Docker](https://www.docker.com/get-started)
- [Docker Compose](https://docs.docker.com/compose/install/)

## Instalasi dan Menjalankan Proyek

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/username/note-app.git
    cd note-app
    ```

2.  **Salin File Environment**
    Salin file `.env.example` menjadi `.env`. File ini sudah berisi konfigurasi yang sesuai untuk lingkungan Docker.
    ```bash
    cp .env.example .env
    ```


3.  **Build dan Jalankan Container Docker**
    Jalankan perintah berikut untuk membangun image dan menjalankan semua service (aplikasi, database, redis) di background.
    ```bash
    docker-compose up -d --build
    ```
    *Proses ini akan secara otomatis menjalankan `composer install` dan `npm install` seperti yang didefinisikan di `Dockerfile`.*

4.  **Jalankan Migrasi Database**
    Setelah container berjalan, jalankan migrasi database untuk membuat tabel-tabel yang diperlukan.
    ```bash
    docker-compose exec app php artisan migrate
    ```

5.  **Akses Aplikasi**
    Sekarang aplikasi sudah berjalan dan dapat diakses melalui browser di:
    http://localhost:9000

## Perintah Berguna

- **Masuk ke dalam container aplikasi (bash):**
  ```bash
  docker-compose exec app bash
  ```
- **Menjalankan Artisan command:**
  ```bash
  docker-compose exec app php artisan migrate
  ```

- **Menjalankan Artisan command: untuk data dummy**
  ```bash
  docker-compose exec app php artisan db:seed
  ```

- **Menghentikan semua service:**
  ```bash
  docker-compose down
  ```

## Lisensi

Proyek ini dilisensikan di bawah MIT License.
