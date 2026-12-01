<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keuken;

class KeukenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Keuken::insert([
    [
        'name' => 'Italiaans',
        'discription' => 'Pasta, pizza en risotto: simpel, betaalbaar en altijd lekker.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Surinaams',
        'discription' => 'Kruidige gerechten zoals roti, nasi en bami met veel smaak.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Turks',
        'discription' => 'Verse groenten, gehakt en brood, perfect voor een snelle maaltijd.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Indonesisch',
        'discription' => 'Rijst- en noedelgerechten met ketjap, sambal en pinda.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Hollands',
        'discription' => 'Stamppot, erwtensoep en andere stevige klassiekers uit de Nederlandse keuken.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]); 
    }
}
