<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recept overzicht</title>
</head>

<body>
    <h1>Recept overzicht</h1>

    @if($recept->isEmpty())
        <p>Geen Recept gevonden.</p>
    @else
        @foreach($recept as $recepts)
            <div>
                <h2>
                    <a href="/recepts/{{ $recepts->id }}">{{ $recepts->titel }}</a>
                </h2>

                <p>{{ $recepts->inleiding }}</p>
                <p>Categorie: {{ $recepts->Keuken->name ?? 'Onbekend' }}</p>
            </div>
        @endforeach
    @endif
</body>

</html>