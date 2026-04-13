<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_id' => ['sometimes', 'exists:properties,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'invoice_file' => ['nullable', 'file', 'mimes:pdf,jpeg,png', 'max:5120'],
            'expense_date' => ['sometimes', 'date'],
        ];
    }
}
