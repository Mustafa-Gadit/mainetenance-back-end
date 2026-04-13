<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'asset_id',
        'facility_id',
        'title',
        'description',
        'frequency',
        'next_due_date',
        'assigned_to',
    ];

    protected $casts = [
        'next_due_date' => 'date',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }
}
