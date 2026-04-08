<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'unit_id',
        'ticket_category_id',
        'assigned_to',
        'property_id',
        'facility_id',
        'asset_id',
        'subject',
        'description',
        'priority',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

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
