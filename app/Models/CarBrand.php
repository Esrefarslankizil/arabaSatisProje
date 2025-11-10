<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarBrand extends Model
{
    protected $table = 'car_brands';

    protected $fillable = [
        'name',
    ];

    public function models()
    {
        return $this->hasMany(CarBrandModel::class, 'brand_id', 'id');
    }


}

