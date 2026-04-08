<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'address'];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class)
            ->withTimestamps();
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
