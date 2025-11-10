<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Damage extends Model
{
    protected $table = 'damages';


    public function car(){


        return $this->hasOne('Car');


    }


}
