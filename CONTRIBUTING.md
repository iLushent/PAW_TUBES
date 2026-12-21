# Panduan Kontribusi Tim (Kelompok 8)


## Setup lokal
1. `composer install`
2. `copy .env.example .env`, lalu `php artisan key:generate`
3. Atur `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=pisang_ijo_makassar`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong)
4. `php artisan migrate:fresh --seed`
5. `npm install` lalu `npm run build`
6. `php artisan serve`

# PHP HARUS 8.3 KALO MAU RUN