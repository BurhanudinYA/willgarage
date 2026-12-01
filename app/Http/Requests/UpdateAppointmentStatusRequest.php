<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['Menunggu', 'Sedang Dikerjakan', 'Selesai', 'Batal'])],
            'mechanic_id' => ['nullable', 'exists:users,user_id'],
        ];
    }
}