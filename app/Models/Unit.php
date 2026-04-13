<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['floor_id', 'unit_type_id', 'number', 'square_feet'];

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function unitType()
    {
        return $this->belongsTo(UnitType::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role_type', 'start_date', 'end_date')
            ->withTimestamps();
    }

    public function maintenanceCharges()
    {
        return $this->hasMany(MaintenanceCharge::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
