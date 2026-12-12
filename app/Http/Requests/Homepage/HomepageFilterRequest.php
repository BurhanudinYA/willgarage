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
            'role' => [],
        ];
    }

    public function resolveRole(): string {
        $validatedRole = $this->validated('role');
        if ($this->user()) {
            return $this->user()->role;
        }

        return User::ROLE_ADMIN;
    }
}
