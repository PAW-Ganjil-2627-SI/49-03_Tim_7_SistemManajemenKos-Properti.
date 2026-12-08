# Sistem Manajemen Kos & Properti

Tugas Besar PAW - Kelompok 7 (49-03), dibangun dengan Laravel.

## Modul
- Data Penghuni
- Master Kamar

## Cara menjalankan
    cd Sistem-Manajemen-Kos
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan db:seed --class=KamarSeeder
    php artisan serve
