<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commentar;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image_url',
        'stock',
    ];

    public function commentars()
    {
        return $this->hasMany(Commentar::class);
    }
}
