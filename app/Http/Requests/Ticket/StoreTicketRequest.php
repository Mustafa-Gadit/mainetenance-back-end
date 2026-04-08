<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'unit_id' => 'required|exists:units,id',
            'ticket_category_id' => 'required|exists:ticket_categories,id',
            'property_id' => 'required|exists:properties,id',
            'facility_id' => 'nullable|exists:facilities,id',
            'asset_id' => 'nullable|exists:assets,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'nullable|in:low,medium,high,urgent',
        ];
    }
}
