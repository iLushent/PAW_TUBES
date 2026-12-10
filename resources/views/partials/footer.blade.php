<footer class="relative mt-24 overflow-hidden bg-wine-950 text-wine-100">
    <div class="h-[3px] bg-gradient-to-r from-wine-700 via-gold-400 to-ruby-500"></div>
    <div class="pattern-lattice absolute inset-0 top-[3px] opacity-70" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-6xl px-4 pb-8 pt-14 sm:px-6">
        <div class="flex flex-col items-center text-center">
            @include('partials.brand-mark', ['size' => 'size-16', 'tone' => 'light'])
            <p class="mt-4 font-display text-3xl font-bold text-gold-100">Pisang Ijo Makassar</p>
            <div class="ornament mt-3"><i></i></div>
            <p class="mt-4 max-w-xl text-sm leading-relaxed text-wine-200">
                Es Pisang Ijo dan Es Mambo rumahan khas Makassar yang dibuat segar setiap subuh. Melayani pembelian satuan maupun pesanan acara sekolah, kantor, dan keluarga.
            </p>
        </div>

        <div class="mt-12 grid gap-10 border-t border-gold-400/20 pt-10 text-center sm:grid-cols-3 sm:text-left">
            <div>
                <h3 class="eyebrow-light">Navigasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-wine-200">
                    <li><a href="{{ route('home') }}" class="transition hover:text-gold-200">Beranda</a></li>
                    <li><a href="{{ route('menu') }}" class="transition hover:text-gold-200">Daftar Menu</a></li>
                    <li><a href="{{ route('cart.index') }}" class="transition hover:text-gold-200">Keranjang</a></li>
                </ul>
            </div>

            <div>
                <h3 class="eyebrow-light">Lokasi</h3>
                <p class="mt-4 text-sm leading-relaxed text-wine-200">
                    Jl. Hj. Musa No. 142, Petukangan Utara, Pesanggrahan, Jakarta Selatan
                </p>
            </div>

            <div>
                <h3 class="eyebrow-light">Jam Buka</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-wine-200">
                    <li>Setiap hari &middot; 09.00 &ndash; 20.00 WIB</li>
                    <li class="font-medium text-gold-200">Pre-order dibuka H-1</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-2 border-t border-gold-400/20 pt-6 text-[11px] uppercase tracking-[0.16em] text-wine-300 sm:flex-row">
            <p>&copy; {{ date('Y') }} UMKM Pisang Ijo Makassar</p>
            <p>Sistem Informasi Manajemen Operasional</p>
        </div>
    </div>
</footer>
