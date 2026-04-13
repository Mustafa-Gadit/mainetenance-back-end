<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'facility_id',
        'asset_id',
        'title',
        'amount',
        'invoice_file',
        'expense_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
