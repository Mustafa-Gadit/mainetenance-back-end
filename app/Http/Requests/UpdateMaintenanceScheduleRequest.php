<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMaintenanceScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_id' => ['sometimes', 'exists:properties,id'],
            'asset_id' => ['nullable', 'exists:assets,id', 'required_without:facility_id'],
            'facility_id' => ['nullable', 'exists:facilities,id', 'required_without:asset_id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'frequency' => ['sometimes', 'in:daily,weekly,monthly,yearly'],
            'next_due_date' => ['sometimes', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }
}
