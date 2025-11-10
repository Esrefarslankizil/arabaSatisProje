<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarBrandModel;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
   public function index(Request $request){

       $query = Car::where('status' , 1)->with('user','model.brand','district.city','image' );// $query filtrelme işleminde soruguları tutacak nesne.


       if($request->filled('brand')){
           $query->whereHas('model.brand' , function($q) use ($request){
               $q->where('id' , $request->brand_id);
           });
       }


           if($request->filled('model')){
               $query->whereHas('model ' , function($q) use ($request){
                   $q->where('id' , $request->model_id);
               });
           }

           if($request->filled('city')){
               $query->whereHas('district.city' , function($q) use ($request){

                   $q->where('id' , $request->city_id);

               });
           }


           if($request->filled('year')){
               $query->where('year' , $request->year);
           }

           if($request->filled('maxPrice')){
               $query->where('price' , '<=' , $request->maxPrice );
           }
           if($request->filled('minPrice')){
               $query->where('price' , '>=' , $request->minPrice );
           }
           if($request->filled('minKm')){
               $query->where('km' , '>=' , $request->minKM );
           }
           if($request->filled('maxKm')){
               $query->where('km' , '<=' , $request->maxKM );
           }


           $cars = $query->latest()->get();

       $cities = City::all();
       $brands = CarBrand::all();
       $models = CarBrandModel::all();

       return view('home' , compact('cars' , 'cities' , 'brands' , 'models'));
   }

    public function show($id)
    {
        $car = Car::with(['district.city','user','image','model.brand'])->find($id);
        return view('show', compact('car'));
    }


}
