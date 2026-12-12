<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class House extends Model
{
    use HasFactory;


    protected $fillable = [
        'category_id',
        'location_id',
        'title',
        'description',
        'length',
        'width'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(HousePost::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }
}
