<?php

namespace App\Http\Requests\EmployeeProfile;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'designation' => 'required|string|max:255',
        ];
    }
}
