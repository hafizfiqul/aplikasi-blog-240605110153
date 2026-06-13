# Aplikasi Blog - 240605110153

## Deskripsi
Sistem Manajemen Blog (CMS) berbasis Laravel yang memiliki fitur
pengelolaan artikel, penulis, dan kategori artikel, serta halaman
publik untuk pengunjung.

## Akun Admin

- Username: `admin`
- Password: `admin12345`

## Cara Menjalankan Aplikasi

1. Clone repositori ini
   git clone https://github.com/hafizfiqul/aplikasi-blog-240605110153.git

2. Masuk ke folder proyek
   cd aplikasi-blog-240605110153-main

3. Install dependencies
   composer install

4. Salin file .env
   cp .env.example .env

5. Generate app key
   php artisan key:generate

6. Sesuaikan konfigurasi database di file .env
   DB_DATABASE=db_blog_240605110153
   DB_USERNAME=root
   DB_PASSWORD=

7. Jalankan migrasi dan seeder untuk membuat tabel sekaligus akun admin
   php artisan migrate --seed

8. Buat symbolic link storage
   php artisan storage:link

9. Jalankan server
   php artisan serve

10. Akses di browser
    http://localhost:8000

## Video Demonstrasi
[Link YouTube](https://youtu.be/krZCSM3cDx0)
