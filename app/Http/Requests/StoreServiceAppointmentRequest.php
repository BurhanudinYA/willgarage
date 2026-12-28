<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'exists:vehicles,vehicle_id'],
            'mechanic_id' => ['nullable', 'exists:users,user_id'],
            'service_id' => ['nullable', 'exists:services,service_id'],
            'booking_date' => ['required', 'date'],
        ];
    }
}