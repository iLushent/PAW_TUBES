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

## Aturan branching
- `main` hanya berisi kode yang sudah jalan dan di-review.
- Jangan push langsung ke `main`. Selalu lewat Pull Request.
- Nama branch: `feature/nama-fitur` (contoh `feature/laporan-penjualan`).
- Sebelum mulai kerja: `git switch main`, `git pull origin main`, lalu `git switch -c feature/nama-fitur`.

## Format commit
`jenis: deskripsi singkat`, dengan jenis: `feat`, `fix`, `docs`, `chore`.
Contoh: `feat: tambah filter status order`

## Pull Request
1. Push branch, lalu buka PR ke `main` di GitHub.
2. Tulis apa yang berubah dan file milik siapa yang tersentuh.
3. Minta review minimal satu anggota lain sebelum merge.