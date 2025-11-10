<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarBrand;
use App\Models\CarBrandModel;

class CarBrandModelSeeder extends Seeder
{
    public function run()
    {
        // Her markayı bul, varsa modellerini ekle
        $brandsWithModels = [
            'Toyota' => ['Corolla', 'Yaris', 'RAV4', 'Hilux', 'Camry'],
            'Renault' => ['Clio', 'Megane', 'Symbol', 'Captur', 'Talisman'],
            'Fiat' => ['Egea', 'Panda', '500', 'Doblo', 'Tipo'],
            'Volkswagen' => ['Golf', 'Polo', 'Passat', 'Tiguan', 'Caddy'],
            'Hyundai' => ['i20', 'i30', 'Tucson', 'Elantra', 'Bayon'],
            'Peugeot' => ['208', '308', '3008', '508', '2008'],
            'Opel' => ['Astra', 'Corsa', 'Mokka', 'Crossland', 'Insignia'],
            'Dacia' => ['Duster', 'Sandero', 'Jogger', 'Lodgy', 'Dokker'],
            'Ford' => ['Focus', 'Fiesta', 'Kuga', 'Mondeo', 'Puma'],
            'Citroen' => ['C3', 'C4', 'C5 Aircross', 'Berlingo', 'Ami'],
            'Honda' => ['Civic', 'CR-V', 'Jazz', 'HR-V', 'Accord'],
            'Mercedes-Benz' => ['A-Class', 'C-Class', 'E-Class', 'GLA', 'GLC'],
            'BMW' => ['1 Serisi', '3 Serisi', '5 Serisi', 'X1', 'X5'],
            'Audi' => ['A3', 'A4', 'A6', 'Q3', 'Q5'],
            'Nissan' => ['Qashqai', 'Juke', 'Micra', 'X-Trail', 'Navara'],
            'Skoda' => ['Octavia', 'Superb', 'Kamiq', 'Kodiaq', 'Scala'],
            'Seat' => ['Ibiza', 'Leon', 'Ateca', 'Arona', 'Toledo'],
            'Kia' => ['Rio', 'Ceed', 'Sportage', 'Picanto', 'Stonic'],
            'Suzuki' => ['Swift', 'Vitara', 'Jimny', 'SX4', 'Baleno'],
            'Volvo' => ['XC40', 'XC60', 'XC90', 'S60', 'V40'],
            'Tesla' => ['Model 3', 'Model Y', 'Model S', 'Model X'],
            'BYD' => ['Atto 3', 'Seal', 'Dolphin', 'Tang'],
            'Chery' => ['Tiggo 7', 'Tiggo 8', 'Omoda 5'],
            'MG' => ['ZS', 'HS', 'MG4'],
            'Togg' => ['T10X'],
        ];

        foreach ($brandsWithModels as $brandName => $models) {
            $brand = CarBrand::where('name', $brandName)->first();

            if ($brand) {
                foreach ($models as $modelName) {
                    CarBrandModel::create([
                        'car_brand_id' => $brand->id,
                        'name' => $modelName,
                    ]);
                }
            }
        }
    }
}
