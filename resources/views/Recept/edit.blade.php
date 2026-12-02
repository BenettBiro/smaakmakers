<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Recept aanpassen</title>
</head>
<x-layout title="recepten edit">

    <body>
        <h1>Recept aanpassen</h1>
        
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
        
        <form action="/recepts/{{ $recept->id }}" method="POST">
            @csrf
            @method('PUT')
            
            <label>Keuken</label>
            <select name="keuken_id">
                @foreach($keukens as $keuken)
                <option value="{{ $keuken->id }}" @selected($keuken->id == $recept->keuken_id)>
                    {{ $keuken->name }}
                </option>
                @endforeach
            </select>
            
            <label>Titel</label>
            <input type="text" name="titel" value="{{ old('titel', $recept->titel) }}">
            
            <label>Inleiding</label>
            <textarea name="inleiding">{{ old('inleiding', $recept->inleiding) }}</textarea>
            
            <label>Bereidingstijd (minuten)</label>
            <input type="number" name="bereidingstijd" min="1" value="{{ old('bereidingstijd', $recept->bereidingstijd) }}">
            
            <label>Aantal personen</label>
            <input type="number" name="aantal_personen" min="1" value="{{ old('aantal_personen', $recept->aantal_personen) }}">
            
            <label>Kosten per persoon (€)</label>
            <input type="number" name="kosten_pp" min="0" value="{{ old('kosten_pp', $recept->kosten_pp) }}">
            
            <label>Bron (optioneel)</label>
            <input type="text" name="bron" value="{{ old('bron', $recept->bron) }}">
            
            <button type="submit">Opslaan</button>
        </form>
        
        <form action="/recepts/{{ $recept->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">Verwijderen</button>
        </form>
    </body>
</x-layout>
</html>