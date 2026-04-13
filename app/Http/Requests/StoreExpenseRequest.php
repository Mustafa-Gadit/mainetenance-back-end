<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_id' => ['required', 'exists:properties,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'invoice_file' => ['nullable', 'file', 'mimes:pdf,jpeg,png', 'max:5120'], // max 5MB
            'expense_date' => ['required', 'date'],
        ];
    }
}
