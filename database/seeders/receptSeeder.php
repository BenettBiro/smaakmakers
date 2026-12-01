<?php

namespace Database\Seeders;

use App\Models\Keuken;
use App\Models\Recept;
use Illuminate\Database\Seeder;

class receptSeeder extends Seeder
{
    public function run(): void
    {
        $italiaans = Keuken::where('name', 'Italiaans')->first();
        $surinaams = Keuken::where('name', 'Surinaams')->first();
        $turks = Keuken::where('name', 'Turks')->first();
        $indonesisch = Keuken::where('name', 'Indonesisch')->first();
        $hollands = Keuken::where('name', 'Hollands')->first();

        Recept::insert([
            [
                'keuken_id' => $italiaans?->id,
                'titel' => 'Pasta aglio e olio',
                'inleiding' => 'Een klassieker met knoflook en olijfolie, klaar in een kwartier.',
                'bereidingstijd' => 15,
                'aantal_personen' => 2,
                'kosten_pp' => 2,
                'bron' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keuken_id' => $italiaans?->id,
                'titel' => 'Pizza van de pan',
                'inleiding' => 'Geen oven nodig: een snelle pizza uit de koekenpan.',
                'bereidingstijd' => 25,
                'aantal_personen' => 1,
                'kosten_pp' => 3,
                'bron' => 'Kookboek Studentenkeuken',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keuken_id' => $surinaams?->id,
                'titel' => 'Surinaamse bami',
                'inleiding' => 'Gekruide noedels met kip en groenten, ideaal om voor te koken.',
                'bereidingstijd' => 35,
                'aantal_personen' => 4,
                'kosten_pp' => 3,
                'bron' => 'Oma van Shanti',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keuken_id' => $turks?->id,
                'titel' => 'Menemen',
                'inleiding' => 'Turkse roerei met tomaat en paprika, lekker met brood.',
                'bereidingstijd' => 15,
                'aantal_personen' => 2,
                'kosten_pp' => 2,
                'bron' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keuken_id' => $indonesisch?->id,
                'titel' => 'Nasi goreng',
                'inleiding' => 'Gebakken rijst met ketjap en een gebakken ei erbovenop.',
                'bereidingstijd' => 20,
                'aantal_personen' => 2,
                'kosten_pp' => 2,
                'bron' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keuken_id' => $hollands?->id,
                'titel' => 'Boerenkool stamppot',
                'inleiding' => 'Stevige winterkost met rookworst, goedkoop en vullend.',
                'bereidingstijd' => 30,
                'aantal_personen' => 3,
                'kosten_pp' => 3,
                'bron' => 'Oma van Benett',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}