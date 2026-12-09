<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'province',
        'district',
        'commune',
        'village',
        'address',
        'latitude',
        'longitude',
    ];

    public function house():HasMany{
        return $this->hasMany(House::class);
    }

    use HasFactory;
}
