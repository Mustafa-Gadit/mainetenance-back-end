<?php

namespace App\Http\Requests\Unit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'floor_id' => 'exists:floors,id',
            'unit_type_id' => 'exists:unit_types,id',
            'number' => 'string|max:255',
            'square_feet' => 'nullable|numeric|min:0',
        ];
    }
}
