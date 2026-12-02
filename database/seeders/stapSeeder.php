<?php

namespace Database\Seeders;

use App\Models\Recept;
use App\Models\Stap;
use Illuminate\Database\Seeder;

class stapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pasta = Recept::where('titel', 'Pasta aglio e olio')->first();
        $pizza = Recept::where('titel', 'Pizza van de pan')->first();
        $bami = Recept::where('titel', 'Surinaamse bami')->first();
        $menemen = Recept::where('titel', 'Menemen')->first();
        $nasi = Recept::where('titel', 'Nasi goreng')->first();
        $stamppot = Recept::where('titel', 'Boerenkool stamppot')->first();

        Stap::insert([
            // Pasta aglio e olio
            ['recept_id' => $pasta?->id, 'volgnummer' => 1, 'beschrijving' => 'Kook de spaghetti in ruim water met zout.', 'tip' => 'Bewaar een kopje kookwater voor de saus.', 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $pasta?->id, 'volgnummer' => 2, 'beschrijving' => 'Snijd de knoflook in dunne plakjes en bak die zachtjes in olijfolie.', 'tip' => 'Laat de knoflook niet bruin worden, dan wordt hij bitter.', 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $pasta?->id, 'volgnummer' => 3, 'beschrijving' => 'Meng de pasta met de knoflookolie en wat kookwater.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],

            // Pizza van de pan
            ['recept_id' => $pizza?->id, 'volgnummer' => 1, 'beschrijving' => 'Meng bloem, water, olie en een snufje zout tot een deeg.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $pizza?->id, 'volgnummer' => 2, 'beschrijving' => 'Rol het deeg uit en bak het in een koekenpan tot de onderkant goudbruin is.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $pizza?->id, 'volgnummer' => 3, 'beschrijving' => 'Beleg met tomatensaus en kaas en bak met deksel tot de kaas gesmolten is.', 'tip' => 'Een deksel zorgt dat de bovenkant ook gaar wordt.', 'created_at' => now(), 'updated_at' => now()],

            // Surinaamse bami
            ['recept_id' => $bami?->id, 'volgnummer' => 1, 'beschrijving' => 'Kook de bami volgens de verpakking en laat uitlekken.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $bami?->id, 'volgnummer' => 2, 'beschrijving' => 'Bak de kip met ui, knoflook en kruiden.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $bami?->id, 'volgnummer' => 3, 'beschrijving' => 'Voeg de groenten toe en bak een paar minuten mee.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $bami?->id, 'volgnummer' => 4, 'beschrijving' => 'Schep de bami erdoor en breng op smaak met ketjap.', 'tip' => 'Lekker met een beetje sambal.', 'created_at' => now(), 'updated_at' => now()],

            // Menemen
            ['recept_id' => $menemen?->id, 'volgnummer' => 1, 'beschrijving' => 'Bak de paprika in olie tot hij zacht is.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $menemen?->id, 'volgnummer' => 2, 'beschrijving' => 'Voeg de tomaat toe en laat een paar minuten pruttelen.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $menemen?->id, 'volgnummer' => 3, 'beschrijving' => 'Breek de eieren erboven en roer zachtjes tot ze net gestold zijn.', 'tip' => 'Haal de pan op tijd van het vuur, dan blijft het smeuïg.', 'created_at' => now(), 'updated_at' => now()],

            // Nasi goreng
            ['recept_id' => $nasi?->id, 'volgnummer' => 1, 'beschrijving' => 'Kook de rijst en laat hem afkoelen.', 'tip' => 'Rijst van de dag ervoor werkt het best.', 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $nasi?->id, 'volgnummer' => 2, 'beschrijving' => 'Bak ui en knoflook in een wok of grote pan.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $nasi?->id, 'volgnummer' => 3, 'beschrijving' => 'Voeg de rijst en ketjap toe en roerbak een paar minuten.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $nasi?->id, 'volgnummer' => 4, 'beschrijving' => 'Bak een ei en leg dat op de nasi.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],

            // Boerenkool stamppot
            ['recept_id' => $stamppot?->id, 'volgnummer' => 1, 'beschrijving' => 'Schil de aardappels en kook ze samen met de boerenkool gaar.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $stamppot?->id, 'volgnummer' => 2, 'beschrijving' => 'Verwarm de rookworst in heet water.', 'tip' => 'Laat het water niet koken, anders knapt de worst.', 'created_at' => now(), 'updated_at' => now()],
            ['recept_id' => $stamppot?->id, 'volgnummer' => 3, 'beschrijving' => 'Giet af en stamp alles fijn met een scheutje melk en boter.', 'tip' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
