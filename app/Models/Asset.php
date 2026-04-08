<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'facility_id',
        'name',
        'description',
        'purchase_date',
        'warranty_expiry',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}
