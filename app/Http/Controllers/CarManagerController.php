<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarBrandModel;
use App\Models\City;
use App\Models\District;
use App\Models\MediaGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarManagerController extends Controller
{

    public function create (Request $request) {

        $car = new Car();

       $cities = City::all();
       $districts = District::all();
       $carBrandModels = CarBrandModel::all();
       $carBrands = CarBrand::all();

        return view('Panel.cars.create' , compact('cities','districts','carBrandModels','carBrands'));
    }

    public function store (Request $request){

        $car = new Car();
        $image = MediaGallery::class;

        $car->user_id = auth()->id();
        $car->damage_id = 1;
        $car->descriptionReject = "Admin Tarafından Doldurulacak.";
        $car->status = 0 ;
        $car->color = $request->color;
        $car->gear_type = $request->gear_type;
        $car->fuel_type = $request->fuel_type;
        $car->warranty_status = $request->warranty_status ? 1 : 0;
        $car->model_id= $request->car_brand_model;
        $car->year = $request->year;
        $car->price= $request->price;
        $car->km = $request->km;
        $car->damage = $request->damage;
        $car->district_id = $request->district_id;
        $car->description = $request->note;


        $car->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/cars'), $filename);

                MediaGallery::create([
                    'car_id' => $car->id,
                    'media'  => 'images/cars/' . $filename
                ]);
            }
        }




        return redirect()->route('home');

    }

    public function edit ($id){


        $cities = City::all();
        $districts = District::all();
        $carBrandModels = CarBrandModel::all();
        $carBrands = CarBrand::all();
        $car = Car::with(['district.city','user','image','model.brand'])->find($id);
        return view('Panel.cars.edit' , compact('car', 'carBrandModels','carBrands','cities','districts'));
    }

    public function update ($id, Request $request){


        $car  = Car::find($id);



        $car->damage_id = 1;
        $car->status = 0;
        $car->color = $request->color;
        $car->gear_type = $request->gear_type;
        $car->fuel_type = $request->fuel_type;
        $car->warranty_status = $request->warranty_status ? 1 : 0;
        $car->model_id= $request->car_brand_model;
        $car->year = $request->year;
        $car->price= $request->price;
        $car->km = $request->km;
        $car->damage = $request->damage;
        $car->district_id = $request->district_id;
        $car->description = $request->note;

        $car->save();



        return redirect()->route('cars.index')->with('success' , 'ilan başarıyla güncellendi ');
    }




    public function userİndex(){

        $user = auth()->user();

        $cars = Car::with('model.brand')->where('user_id',$user->id)->get();


        return view('Panel.cars.index', compact('cars'));
    }



    public function destroy ($id){

        $car = Car::find($id);

        if ($car->image && $car->image->count() > 0) {
            foreach ($car->image as $media) {
                if (file_exists(storage_path('app/public/' . $media->media))) {
                    unlink(storage_path('app/public/' . $media->media));
                }
                $media->delete();
            }
        }

        $car->delete();



        return redirect()->route('cars.index');
    }

}
