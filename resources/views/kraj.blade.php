<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rozpoznaj kraj — Złoty Gral</title>
    <link rel="stylesheet" href="{{ asset('gra.css') }}">
    @viteReactRefresh
    @vite('resources/js/app.jsx')
</head>
<body>
    <main class="karta">
        @include('panel-gry')
        <h1>Rozpoznaj kraj</h1>
        <p>Odgadnij kraj na podstawie zdjęcia!</p>

        <p>Pytanie {{ $numer }} z {{ $liczbaPytan }}</p>

        <div class="obrazek-zagadki zdjecie-kraju">
            <img
                src="{{ asset($zagadka['obrazek']) }}"
                alt="Miejsce w kraju do rozpoznania"
            >
        </div>

        @if (isset($gra['wybrana']))
            <p>Twoja odpowiedź: {{ $gra['wybrana'] }}</p>

            @if ($gra['czy_poprawna'])
                <p>✅ Dobra odpowiedź!</p>
            @else
                <p>❌ Błędna odpowiedź.</p>
                <p>Poprawna odpowiedź: {{ $zagadka['poprawna'] }}</p>
            @endif

            <form action="/quiz/kraj/nastepne" method="POST">
                @csrf
                <button type="submit">
                    {{ $numer === $liczbaPytan ? 'Zobacz wynik' : 'Następne pytanie' }}
                </button>
            </form>
        @else
            <div
                id="odpowiedzi-quizu"
                data-quiz="{{ json_encode([
                    'odpowiedzi' => $zagadka['odpowiedzi'],
                    'adres' => '/quiz/kraj/odpowiedz',
                    'csrf' => csrf_token(),
                ]) }}"
            ></div>

            @error('odpowiedz')
                <p>Wybierz jedną z dostępnych odpowiedzi.</p>
            @enderror
        @endif

        <p>Punkty: {{ $gra['punkty'] }}</p>

        <a href="/kategorie">Wróć do kategorii</a>
    </main>
</body>
</html>