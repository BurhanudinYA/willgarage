<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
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
            'phone' => $this->has('phone')
                ? trim((string) $this->input('phone'))
                : null,
        ]);
    }

    public function rules(): array
    {
        $vehicle = $this->route('vehicle');
        $vehicleId = is_object($vehicle) ? $vehicle->getKey() : $vehicle;

        return [
            'license_plate' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehicles', 'license_plate')->ignore($vehicleId, 'vehicle_id'),
            ],
            'vehicle_type' => ['required', 'in:Mobil,Motor'],
            'brand_and_model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}