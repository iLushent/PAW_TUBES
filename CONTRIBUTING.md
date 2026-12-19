# Panduan Kontribusi Tim (Kelompok 8)

## Standar lingkungan
- PHP 8.3 atau lebih baru (proyek menolak PHP 8.2)
- Composer
- Node.js LTS terbaru (cek dengan `node -v`; Vite 8 butuh Node 20.19+)
- MySQL (via Laragon), Laravel sesuai `composer.lock`

## Setup lokal
1. `composer install`
2. `copy .env.example .env`, lalu `php artisan key:generate`
3. Atur `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=pisang_ijo_makassar`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong)
4. `php artisan migrate:fresh --seed`
5. `npm install` lalu `npm run build`
6. `php artisan serve`
