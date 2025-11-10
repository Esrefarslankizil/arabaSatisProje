<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function approvePage(){

     $cars = Car::with(['district.city','user','image','model.brand'])->where('status' , 0)->get();

        return view('panel.admin.admin',compact('cars'));

    }


    public function approve($id){




        $car = Car::find($id);

        if ($car  !=null){
            $car->status = 1 ;
            $car->save();

            return redirect()->back();
        }else{
            abort(404);
        }

    }

    public function reject($id , Request $request){

        $car = Car::find($id);
        $car->status = 0;
        $car->save();
        return redirect()->back();
    }


}
