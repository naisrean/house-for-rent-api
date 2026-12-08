<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable =[
        'name',
        'description',
        'status',
    ];

    protected function casts(): array{

        return[
            'status' => 'boolean',
        ];
    }

    public function house() : HasMany{
        return $this->hasMany(House::class);
    }
}
