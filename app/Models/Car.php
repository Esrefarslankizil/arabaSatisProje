<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{

   use softDeletes;
    protected $table = 'cars';



   /* public function brand(){
        return $this->belongsTo(CarBrand::class , 'model_id', 'id');
    }*/

    public function model()
    {
        return $this->belongsTo(CarBrandModel::class , 'model_id', 'id');
    }

    public function image(){
        return $this->hasMany(MediaGallery::class, 'car_id', 'id');
    }

    public function damages(){
        return $this->belongsTo(Damage::class, 'car_id', 'id');
    }


    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function district(){

        return $this->belongsTo(District::class, 'district_id', 'id');


    }
}
