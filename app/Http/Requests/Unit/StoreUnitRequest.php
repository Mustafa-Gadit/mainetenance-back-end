<?php

namespace App\Http\Requests\Unit;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'floor_id' => 'required|exists:floors,id',
            'unit_type_id' => 'required|exists:unit_types,id',
            'number' => 'required|string|max:255',
            'square_feet' => 'nullable|numeric|min:0',
        ];
    }
}
