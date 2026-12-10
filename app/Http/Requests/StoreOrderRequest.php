<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Input pesanan langsung oleh Owner/Staf (route staff.orders.store).
 * Field form: customer_name, phone, address, payment_method, payment_status,
 * status, notes, items[product_id] = jumlah.
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses sudah dijaga middleware role di route
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            // Pesanan baru tidak boleh langsung berstatus dibatalkan
            'status' => ['required', Rule::in(['pending', 'diproses', 'selesai'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama pelanggan / pemesan wajib diisi.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
            'items.required' => 'Pilih minimal 1 menu dengan jumlah lebih dari 0.',
            'items.*.integer' => 'Jumlah harus berupa angka bulat.',
            'items.*.min' => 'Jumlah tidak boleh negatif.',
            'items.*.max' => 'Jumlah maksimal 1000 porsi per menu.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (! $validator->errors()->has('items') && $this->selectedItems()->isEmpty()) {
                    $validator->errors()->add('items', 'Pilih minimal 1 menu dengan jumlah lebih dari 0.');
                }
            },
        ];
    }

    /** @return Collection<int, int> [product_id => jumlah] hanya yang jumlahnya > 0 */
    public function selectedItems(): Collection
    {
        return collect($this->input('items', []))
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);
    }
}
