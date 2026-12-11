<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    protected $fillable = [
        'brandname',
        'brandslug',
        'brandimage',
        'status',
        'homestatus',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'brand_id');
    }
}
