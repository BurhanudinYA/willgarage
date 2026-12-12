<?php

namespace App\Http\Requests\Homepage;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomePageFilterRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'role' => [
                'nullable',
                'string',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_SERVICE_ADVISOR,
                    User::ROLE_MECHANIC,
                    User::ROLE_CUSTOMER,
                ]),
            ],
        ];
    }

    public function resolveRole(): string {
        $validatedRole = $this->validated('role');

        if(!empty($validatedRole)) {
            return $validatedRole;
        }

        if ($this->user()) {
            return $this->user()->role;
        }

        return User::ROLE_ADMIN;
    }
}
