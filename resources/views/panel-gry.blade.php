<div class="panel-gry">
    <div id="przelacznik-motywu"></div>

    @isset($gra)
        <div
            id="status-gry"
            data-gra="{{ json_encode([
                'ukonczone' => min(
                    count($gra['pytania']),
                    $gra['indeks'] + (isset($gra['wybrana']) ? 1 : 0)
                ),
                'liczbaPytan' => count($gra['pytania']),
                'start' => $gra['start'] ?? null,
                'koniec' => $gra['koniec'] ?? null,
                'teraz' => time(),
            ]) }}"
        ></div>
    @endisset
</div>