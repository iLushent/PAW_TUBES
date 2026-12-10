<?php

namespace App\Providers;

use App\Support\Cart;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Aplikasi ini hanya satu bahasa: Indonesia.
        App::setLocale('id');

        // @rupiah($angka) -> Rp 15.000   (@rp dipertahankan sebagai alias lama)
        $rupiah = function (string $expression) {
            return "<?php echo 'Rp ' . number_format((float) ({$expression}), 0, ',', '.'); ?>";
        };
        Blade::directive('rupiah', $rupiah);
        Blade::directive('rp', $rupiah);

        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', Cart::count());
        });
    }
}
