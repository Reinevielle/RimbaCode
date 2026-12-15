<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodChain extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'habitat',
        'description',
        'steps',
        'decomposers',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'steps' => 'array',
        'decomposers' => 'array',
        'is_active' => 'boolean',
    ];
}
