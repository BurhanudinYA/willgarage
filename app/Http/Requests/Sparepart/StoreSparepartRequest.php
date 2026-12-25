<?php

namespace App\Http\Requests\Sparepart;

use Illuminate\Foundation\Http\FormRequest;

class StoreSparepartRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'part_code' => ['required', 'string', 'max:50', 'unique:spareparts,part_code'],
            'part_name' => ['required', 'string', 'max:100'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0', 'gte:purchase_price'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array {
        return [
            'part_code.required' => 'Kode sparepart wajib diisi.',
            'part_code.unique' => 'Kode sparepart sudah terdaftar.',
            'part_name.required' => 'Nama sparepart wajib diisi.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.gte' => 'Harga jual tidak boleh lebih kecil dari harga beli.',
            'stock.required' => 'Stok awal wajib diisi.',
            'stock.min' => 'Stok awal tidak boleh negatif.',
        ];
    }
}
