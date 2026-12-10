@extends('layouts.panel')

@section('title', 'Input Pesanan Baru — PIM')
@section('heading', 'Input Pesanan Langsung (Kasir)')
@section('subheading', 'Catat transaksi walk-in atau pesanan WhatsApp dan potong stok otomatis')

@section('actions')
    <a href="{{ route('staff.orders.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('staff.orders.store') }}" class="grid gap-6 lg:grid-cols-12">
    @csrf

    {{-- Pilihan Menu --}}
    <div class="lg:col-span-7 space-y-4">
        <div class="card p-5 bg-white">
            <div class="flex items-center justify-between border-b border-wine-100 pb-3">
                <div>
                    <h2 class="font-display text-base font-bold text-wine-900">1. Pilih Menu &amp; Jumlah</h2>
                    <p class="text-xs text-muted">Isi jumlah porsi pada menu yang dipesan pelanggan.</p>
                </div>
            </div>

            @error('items')
                <div class="mt-3 rounded-xl border border-ruby-200 bg-ruby-50 px-3.5 py-2.5 text-xs font-medium text-ruby-700">
                    {{ $message }}
                </div>
            @enderror

            @if ($products->isEmpty())
                <p class="py-8 text-center text-sm text-muted">Semua menu sedang habis stoknya.</p>
            @else
                <div class="mt-4 divide-y divide-wine-100">
                    @foreach ($products as $product)
                        @php $oldQty = (int) old('items.'.$product->id, 0); @endphp
                        <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="monogram-bg grid size-7 place-items-center rounded-md font-display text-[11px] font-bold tracking-wider text-gold-200">{{ $product->monogram() }}</span>
                                    <p class="truncate text-sm font-semibold text-ink">{{ $product->name }}</p>
                                </div>
                                <p class="mt-0.5 text-xs text-muted">
                                    <span class="font-semibold text-wine-700">@rupiah($product->price)</span>
                                    · Stok tersedia: <span class="font-semibold text-ink">{{ $product->stock }}</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <label for="qty-{{ $product->id }}" class="sr-only">Jumlah {{ $product->name }}</label>
                                <input id="qty-{{ $product->id }}"
                                       type="number"
                                       name="items[{{ $product->id }}]"
                                       value="{{ $oldQty }}"
                                       min="0"
                                       max="{{ $product->stock }}"
                                       data-price="{{ $product->price }}"
                                       class="kasir-qty input w-20 text-center font-semibold">
                                <span class="text-xs text-muted">porsi</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Detail Pelanggan & Pembayaran --}}
    <div class="lg:col-span-5 space-y-4">
        <div class="card p-5 bg-white space-y-4">
            <h2 class="border-b border-wine-100 pb-3 font-display text-base font-bold text-wine-900">2. Data Pelanggan &amp; Pembayaran</h2>

            <div>
                <label for="customer_name" class="label">Nama Pelanggan <span class="text-ruby-600">*</span></label>
                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}"
                       placeholder="Contoh: Ibu Rina / Pelanggan Walk-in" required class="input">
                @error('customer_name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="phone" class="label">No. WhatsApp (Opsional)</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812..." class="input">
                </div>
                <div>
                    <label for="payment_method" class="label">Metode Bayar</label>
                    <select id="payment_method" name="payment_method" class="input">
                        <option value="tunai" @selected(old('payment_method', 'tunai') === 'tunai')>Tunai (Cash)</option>
                        <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer / QRIS</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="payment_status" class="label">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status" class="input">
                        <option value="lunas" @selected(old('payment_status', 'lunas') === 'lunas')>Lunas</option>
                        <option value="belum_bayar" @selected(old('payment_status') === 'belum_bayar')>Belum Bayar</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="label">Status Pesanan</label>
                    <select id="status" name="status" class="input">
                        <option value="selesai" @selected(old('status', 'selesai') === 'selesai')>Selesai (Langsung Jadi)</option>
                        <option value="diproses" @selected(old('status') === 'diproses')>Diproses</option>
                        <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="address" class="label">Keterangan / Alamat (Opsional)</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}"
                       placeholder="Default: Transaksi Langsung di Outlet PIM" class="input">
            </div>

            <div>
                <label for="notes" class="label">Catatan Tambahan</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Es batu terpisah, extra sirup" class="input">{{ old('notes') }}</textarea>
            </div>

            <div class="rounded-2xl bg-wine-50 p-4 border border-wine-200 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-muted">Estimasi Total Tagihan</p>
                    <p id="kasir-total" class="font-display text-2xl font-bold text-wine-800">Rp 0</p>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputs = document.querySelectorAll('.kasir-qty');
        const totalEl = document.getElementById('kasir-total');
        const fmt = new Intl.NumberFormat('id-ID');

        function recalc() {
            let sum = 0;
            inputs.forEach(inp => {
                const qty = Math.max(0, parseInt(inp.value || '0', 10));
                const price = parseInt(inp.dataset.price || '0', 10);
                sum += qty * price;
            });
            totalEl.textContent = 'Rp ' + fmt.format(sum);
        }

        inputs.forEach(inp => inp.addEventListener('input', recalc));
        recalc();
    });
</script>
@endsection
