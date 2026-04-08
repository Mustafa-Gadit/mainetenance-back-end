<?php

namespace App\Http\Requests\UnitType;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'base_maintenance_charge' => 'required|numeric|min:0',
        ];
    }
}
