import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';

function PrzelacznikMotywu() {
    const [ciemny, ustawCiemny] = useState(() => {
        try {
            return localStorage.getItem('motyw') === 'ciemny';
        } catch {
            return false;
        }
    });

    useEffect(() => {
        const motyw = ciemny ? 'ciemny' : 'jasny';

        document.documentElement.dataset.motyw = motyw;

        try {
            localStorage.setItem('motyw', motyw);
        } catch {
            // Motyw działa także bez dostępu do pamięci przeglądarki.
        }
    }, [ciemny]);

    return (
        <button
            type="button"
            className="przelacznik-motywu"
            aria-pressed={ciemny}
            onClick={() => ustawCiemny(!ciemny)}
        >
            {ciemny ? '☀️ Jasny motyw' : '🌙 Ciemny motyw'}
        </button>
    );
}

function StatusGry({ ukonczone, liczbaPytan, start, koniec, teraz }) {
    const [sekundy, ustawSekundy] = useState(() => {
        if (start == null) {
            return 0;
        }

        return Math.max(0, Math.floor((koniec ?? teraz) - start));
    });

    useEffect(() => {
        if (start == null) {
            return;
        }

        const poczatekPomiaru = Date.now();

        function aktualizujCzas() {
            const uplynelo = (Date.now() - poczatekPomiaru) / 1000;
            const aktualnyCzas = koniec ?? (teraz + uplynelo);

            ustawSekundy(
                Math.max(0, Math.floor(aktualnyCzas - start))
            );
        }

        aktualizujCzas();

        if (koniec != null) {
            return;
        }

        const zegar = setInterval(aktualizujCzas, 1000);

        return () => clearInterval(zegar);
    }, [start, koniec, teraz]);

    const minuty = Math.floor(sekundy / 60);
    const pozostaleSekundy = sekundy % 60;

    const czas = `${String(minuty).padStart(2, '0')}:${String(
        pozostaleSekundy
    ).padStart(2, '0')}`;

    return (
        <div className="status-gry">
            <div className="informacje-gry">
                <span>
                    Ukończono: {ukonczone} / {liczbaPytan}
                </span>

                <span>
                    Czas: {start == null ? '—' : czas}
                </span>
            </div>

            <progress
                className="pasek-postepu"
                value={ukonczone}
                max={liczbaPytan || 1}
                aria-label="Postęp rundy"
            />
        </div>
    );
}

function OdpowiedziQuizu({ odpowiedzi, adres, csrf }) {
    const [wybrana, ustawWybrana] = useState(null);

    return (
        <form action={adres} method="POST">
            <input type="hidden" name="_token" value={csrf} />

            {odpowiedzi.map((odpowiedz, indeks) => (
                <p key={indeks}>
                    <label className="odpowiedz">
                        <input
                            type="radio"
                            name="odpowiedz"
                            value={indeks}
                            checked={wybrana === indeks}
                            onChange={() => ustawWybrana(indeks)}
                            required
                        />
                        {' '}
                        {odpowiedz}
                    </label>
                </p>
            ))}

            <button type="submit" disabled={wybrana === null}>
                Sprawdź odpowiedź
            </button>
        </form>
    );
}

const elementMotywu = document.getElementById('przelacznik-motywu');

if (elementMotywu) {
    createRoot(elementMotywu).render(
        <PrzelacznikMotywu />
    );
}

const elementStatusu = document.getElementById('status-gry');

if (elementStatusu) {
    const dane = JSON.parse(elementStatusu.dataset.gra);

    createRoot(elementStatusu).render(
        <StatusGry {...dane} />
    );
}

const elementOdpowiedzi = document.getElementById('odpowiedzi-quizu');

if (elementOdpowiedzi) {
    const dane = JSON.parse(elementOdpowiedzi.dataset.quiz);

    createRoot(elementOdpowiedzi).render(
        <OdpowiedziQuizu {...dane} />
    );
}