import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';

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

const element = document.getElementById('odpowiedzi-quizu');

if (element) {
    const dane = JSON.parse(element.dataset.quiz);

    createRoot(element).render(
        <OdpowiedziQuizu {...dane} />
    );
}