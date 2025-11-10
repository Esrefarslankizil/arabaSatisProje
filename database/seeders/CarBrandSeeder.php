<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarBrand;

class CarBrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Toyota',
            'Renault',
            'Fiat',
            'Volkswagen',
            'Hyundai',
            'Peugeot',
            'Opel',
            'Dacia',
            'Ford',
            'Citroen',
            'Honda',
            'Mercedes-Benz',
            'BMW',
            'Audi',
            'Nissan',
            'Skoda',
            'Seat',
            'Kia',
            'Suzuki',
            'Chevrolet',
            'Volvo',
            'Mazda',
            'Mitsubishi',
            'Mini',
            'Jeep',
            'Land Rover',
            'Alfa Romeo',
            'Subaru',
            'Chery',
            'BYD',
            'Togg',
            'Tesla',
            'MG',
            'SsangYong',
            'Jaguar',
            'Porsche',
            'Cupra',
            'Isuzu',
            'Dongfeng',
            'Haval',
            'Lexus',
            'DS Automobiles',
            'Geely',
            'Roewe',
            'Aiways',
            'Smart',
            'Lada',
            'Proton',
            'Infiniti',
            'Saab'
        ];


        foreach ($brands as $brand) {
            CarBrand::create(['name' => $brand]);
        }
    }
}
