<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'license_plate' => $this->has('license_plate')
                ? strtoupper(trim((string) $this->input('license_plate')))
                : null,
            'vehicle_type' => $this->has('vehicle_type')
                ? trim((string) $this->input('vehicle_type'))
                : null,
            'brand_and_model' => $this->has('brand_and_model')
                ? trim((string) $this->input('brand_and_model'))
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'license_plate' => ['required', 'string', 'max:20', 'unique:vehicles,license_plate'],
            'vehicle_type' => ['required', 'in:Mobil,Motor'],
            'brand_and_model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
        ];
    }
}