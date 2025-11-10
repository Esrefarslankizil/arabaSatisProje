<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarBrandModel extends Model
{
    protected $table = 'car_brand_models';

    protected $fillable = [
        'brand_id',
        'name',
    ];

    public function brand()
    {
        return $this->belongsTo(CarBrand::class, 'car_brand_id', 'id');
    }


    public function car(){
        return $this->belongsTo(Car::class, 'car_id', 'id');
    }
}
