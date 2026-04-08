<?php

namespace App\Http\Requests\EmployeeProfile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'exists:users,id',
            'designation' => 'string|max:255',
        ];
    }
}
