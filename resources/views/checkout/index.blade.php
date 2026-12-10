@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
    <h1 class="mb-6 font-display text-4xl font-extrabold">Checkout</h1>

    @error('cart')
        <div class="mb-5 rounded-xl border border-ruby-200 bg-ruby-50 px-4 py-3 text-sm text-ruby-700" role="alert">{{ $message }} <a href="{{ route('cart.index') }}" class="font-semibold underline">Buka keranjang</a></div>
    @enderror

    <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        @csrf

        <div class="space-y-6">
            <section class="card p-5 sm:p-6">
                <h2 class="font-display text-xl font-bold">Data pemesan</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Nama</label>
                        <input type="text" value="{{ auth()->user()->name }}" disabled class="input bg-wine-50">
                    </div>
                    <div>
                        <label for="phone" class="label">Nomor telepon / WhatsApp</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="081234567890" required class="input">
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="label">Alamat pengantaran</label>
                        <textarea id="address" name="address" rows="3" required class="input" placeholder="Nama jalan, nomor, patokan, kantor/gedung">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="card p-5 sm:p-6">
                <h2 class="font-display text-xl font-bold">Jadwal dan pembayaran</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="pickup_date" class="label">Tanggal ambil / antar</label>
                        <input id="pickup_date" type="date" name="pickup_date" value="{{ old('pickup_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="input">
                        <p class="hint">Untuk jumlah besar, pilih tanggal beberapa hari ke depan.</p>
                        @error('pickup_date') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <fieldset>
                        <legend class="label">Metode pembayaran</legend>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border bg-white px-3 py-2.5 text-sm font-medium has-checked:border-wine-600 has-checked:bg-wine-50 has-checked:ring-2 has-checked:ring-wine-200">
                                    <input type="radio" name="payment_method" value="{{ $value }}" class="accent-wine-700" @checked(old('payment_method', 'tunai') === $value)> {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        <p class="hint">Pembayaran dikonfirmasi kasir setelah uang atau bukti transfer diterima.</p>
                        @error('payment_method') <p class="field-error">{{ $message }}</p> @enderror
                    </fieldset>
                    <div class="sm:col-span-2">
                        <label for="notes" class="label">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="2" class="input" placeholder="Contoh: sirup dipisah, kirim sebelum jam 10">{{ old('notes') }}</textarea>
                        @error('notes') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="card h-fit p-5 lg:sticky lg:top-28">
            <h2 class="font-display text-xl font-bold">Pesanan Anda</h2>
            <ul class="mt-4 divide-y text-sm">
                @foreach ($lines as $line)
                    <li class="flex justify-between gap-3 py-2.5">
                        <span>{{ $line->product->name }} <span class="text-muted">x{{ $line->quantity }}</span></span>
                        <span class="shrink-0 font-semibold">@rupiah($line->subtotal)</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-2 flex items-baseline justify-between border-t pt-4">
                <span class="font-semibold">Total bayar</span>
                <span class="font-display text-2xl font-extrabold text-wine-800">@rupiah($total)</span>
            </div>
            <button class="btn btn-primary btn-lg mt-5 w-full">Buat pesanan</button>
            <a href="{{ route('cart.index') }}" class="btn mt-2 w-full text-wine-700 hover:bg-wine-50">Kembali ke keranjang</a>
        </aside>
    </form>
@endsection
