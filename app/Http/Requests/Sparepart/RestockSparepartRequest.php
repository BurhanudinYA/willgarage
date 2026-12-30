<?php

namespace App\Http\Requests\Sparepart;

use Illuminate\Foundation\Http\FormRequest;

class RestockSparepartRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array {
        return [
            'quantity.required' => 'Jumlah tambah stok wajib diisi.',
            'quantity.integer' => 'Jumlah tambah stok harus berupa angka bulat.',
            'quantity.min' => 'Jumlah tambah stok minimal 1 unit.',
            'description.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}
