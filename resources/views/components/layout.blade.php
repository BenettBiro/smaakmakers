@props(['title' => 'Spelshop'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <header>
        <h1>Smaakmakers</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/keukens">keukens</a>
            <a href="/recepts">recepts</a>
        </nav>
        <hr>
    </header>

    <main>
        {{ $slot }}
    </main>

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Smaakmakers/p>
    </footer>
</body>
</html>