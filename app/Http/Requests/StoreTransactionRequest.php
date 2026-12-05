<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses sudah dijaga middleware role di route
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.exists' => 'Pelanggan tidak ditemukan',
            'payment_method_id.required' => 'Metode pembayaran wajib dipilih',
            'payment_method_id.exists' => 'Metode pembayaran tidak ditemukan',
            'paid_amount.numeric' => 'Nominal bayar harus berupa angka',
            'paid_amount.min' => 'Nominal bayar tidak boleh negatif',
            'items.required' => 'Pilih minimal satu produk',
            'items.min' => 'Pilih minimal satu produk',
            'items.*.product_id.required' => 'Produk wajib dipilih',
            'items.*.product_id.exists' => 'Produk tidak ditemukan',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh dipilih dua kali',
            'items.*.quantity.required' => 'Jumlah wajib diisi',
            'items.*.quantity.integer' => 'Jumlah harus berupa angka',
            'items.*.quantity.min' => 'Jumlah minimal 1',
        ];
    }
}
