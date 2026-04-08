<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    use HasFactory;

    protected $fillable = ['block_id', 'number'];

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
