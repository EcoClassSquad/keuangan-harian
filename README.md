# 📚 Laravel Perpustakaan Admin Panel

Proyek ini adalah panel admin berbasis Laravel untuk mengelola data buku, kategori, penulis, penerbit, dan peminjaman. SweetAlert2 digunakan untuk konfirmasi logout dan notifikasi lainnya.

## ⚙️ Langkah Cepat Instalasi

```bash
# Clone repository
git clone https://github.com/LaluDeyndra/project_buAktia.git
cd project_buAktia

# Salin konfigurasi environment
cp .env.example .env

# Buat database (di MySQL / phpMyAdmin)
# contoh nama database: perpustakaan

# Sesuaikan konfigurasi database di .env
# DB_DATABASE=perpustakaan
# DB_USERNAME=root
# DB_PASSWORD=

# Install dependensi PHP
composer install

# Generate application key
php artisan key:generate

# Jalankan migrasi dan
php artisan migrate

# Install SweetAlert2 via npm
npm install sweetalert2

# Build frontend assets (jika menggunakan Vite atau Laravel Mix)
npm run dev

# Jalankan server
php artisan serve
