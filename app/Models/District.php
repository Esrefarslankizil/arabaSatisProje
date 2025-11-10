<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'districts';


    public function cities(){
        return $this->belongsTo('App\Models\City');
    }


    public function cars(){
        return $this->hasMany('App\Models\Car');
    }

    public function city(){
        return $this->belongsTo('App\Models\City');
    }
}
