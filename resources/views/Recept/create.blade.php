<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Recept toevoegen</title>
</head>
<x-layout title="recepten create">

    <body>
        <h1>Recept toevoegen</h1>
        
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
        
        <form action="/recepts" method="POST">
            @csrf

            <label>Keuken</label>
            <select name="keuken_id">
                @foreach($keukens as $keuken)
                <option value="{{ $keuken->id }}">{{ $keuken->name }}</option>
                @endforeach
            </select>
            
        <label>Titel</label>
        <input type="text" name="titel" value="{{ old('titel') }}">

        <label>Inleiding</label>
        <textarea name="inleiding">{{ old('inleiding') }}</textarea>
        
        <label>Bereidingstijd (minuten)</label>
        <input type="number" name="bereidingstijd" min="1" value="{{ old('bereidingstijd') }}">
        
        <label>Aantal personen</label>
        <input type="number" name="aantal_personen" min="1" value="{{ old('aantal_personen') }}">
        
        <label>Kosten per persoon (€)</label>
        <input type="number" name="kosten_pp" min="0" value="{{ old('kosten_pp') }}">
        
        <label>Bron (optioneel)</label>
        <input type="text" name="bron" value="{{ old('bron') }}">
        
        <button type="submit">Opslaan</button>
    </form>
</body>
</x-layout>
</html>