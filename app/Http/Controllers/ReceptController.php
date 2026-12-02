<?php

namespace App\Http\Controllers;

use App\Models\Keuken;
use App\Models\Recept;
use Illuminate\Http\Request;
use App\Models\Stap;
use Illuminate\Validation\Rule;

class ReceptController extends Controller
{
    public function index(Request $request)
    {
        $zoek = $request->input('zoek');

        $recept = Recept::where('titel', 'like', '%'.$zoek.'%')->get();

        return view('Recept.index', compact('recept', 'zoek'));
    }
    public function stapToevoegen(Request $request, Recept $recept)
{
    $request->validate([
        'volgnummer' => [
            'required',
            'integer',
            'min:1',
            Rule::unique('stap', 'volgnummer')->where('recept_id', $recept->id),
        ],
        'beschrijving' => 'required',
        'tip' => 'nullable',
    ]);

    $recept->stappen()->create($request->all());

    return redirect('/recepts/' . $recept->id);
}

public function stapVerwijderen(Stap $stap)
{
    $receptId = $stap->recept_id;
    $stap->delete();

    return redirect('/recepts/' . $receptId);
}

    public function show(Recept $recept)
    {
        $recept->load('keuken', 'stappen');

        return view('Recept.show', compact('recept'));
    }

    public function create()
    {
        $keukens = Keuken::all();

        return view('Recept.create', compact('keukens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keuken_id' => 'required|exists:keuken,id',
            'titel' => 'required',
            'inleiding' => 'required',
            'bereidingstijd' => 'required|integer|min:1',
            'aantal_personen' => 'required|integer|min:1',
            'kosten_pp' => 'required|integer|min:0',
            'bron' => 'nullable',
        ]);

        Recept::create($request->all());

        return redirect('/recepts');
    }

    public function edit(Recept $recept)
    {
        $keukens = Keuken::all();

        return view('Recept.edit', compact('recept', 'keukens'));
    }

    public function update(Request $request, Recept $recept)
    {
        $request->validate([
            'keuken_id' => 'required|exists:keuken,id',
            'titel' => 'required',
            'inleiding' => 'required',
            'bereidingstijd' => 'required|integer|min:1',
            'aantal_personen' => 'required|integer|min:1',
            'kosten_pp' => 'required|integer|min:0',
            'bron' => 'nullable',
        ]);

        $recept->update($request->all());

      $recept->update($request->all());

    return redirect('/recepts/' . $recept->id)->with('success', 'Het recept is aangepast.');
    }

    public function destroy(Recept $recept)
    {
        $recept->delete();

       $recept->delete();
        return redirect('/recepts')->with('success', 'Het recept is verwijderd.');
    }
}
