<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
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

    /** @return Collection<int, int> [product_id => jumlah] */
    public function selectedItems(): Collection
    {
        return collect($this->input('items', []))
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);
    }
}