<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recept overzicht</title>
</head>
<body>
    <h1>Recept overzicht</h1>

    <p>Geen Recept gevonden.</p>
    @if($Recept->isEmpty())
    @else
        @foreach($Recept as $Recepts)
            <div>
                <h2>{{ $Recepts->titel }}</h2>
                <p>{{ $Recepts->inleiding }}</p>
                <p>Categorie: {{ $Recepts->Keuken->name ?? 'Onbekend' }}</p>
            </div>
        @endforeach
    @endif
</body>
</html>