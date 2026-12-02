<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wynik krajów — Złoty Gral</title>
    <link rel="stylesheet" href="{{ asset('gra.css') }}">
    @viteReactRefresh
    @vite('resources/js/app.jsx')
</head>
<body>
    <main class="karta">
        @include('panel-gry')
        <h1>Koniec gry!</h1>
        <p>Twój wynik: {{ $punkty }} / {{ $liczbaPytan }}</p>

        <form action="/quiz/kraj/nowa" method="POST">
            @csrf
            <button type="submit">Zagraj ponownie</button>
        </form>

        <p><a href="/kategorie">Wróć do kategorii</a></p>
    </main>
</body>
</html>