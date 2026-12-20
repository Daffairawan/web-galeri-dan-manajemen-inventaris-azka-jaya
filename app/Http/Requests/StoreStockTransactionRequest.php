<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_number' => ['required', 'string', 'max:60', 'unique:stock_transactions,transaction_number'],
            'date' => ['required', 'date'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_number.unique' => 'Nomor transaksi sudah tercatat. Gunakan nomor transaksi baru untuk mencegah pencatatan ganda.',
            'quantity.min' => 'Jumlah barang harus lebih besar dari 0.',
        ];
    }
}
