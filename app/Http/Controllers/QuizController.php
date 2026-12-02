<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zagadka;
use App\Models\ZagadkaMarki;
use App\Models\ZagadkaKraju;

class QuizController extends Controller
{
    public function kategorie()
    {
        return view('kategorie');
    }

    public function bajki(Request $request)
    {
        if (!$request->session()->has('quiz_bajki')) {
            $pula = Zagadka::all();

            $pytania = $pula->shuffle()->take(5)->map(function ($zagadka) use ($pula) {
                $bledne = $pula
                    ->pluck('odpowiedz')
                    ->reject(fn ($tytul) => $tytul === $zagadka['odpowiedz'])
                    ->shuffle()
                    ->take(3);

                return [
                    'emoji' => $zagadka['emoji'],
                    'poprawna' => $zagadka['odpowiedz'],
                    'odpowiedzi' => $bledne
                        ->push($zagadka['odpowiedz'])
                        ->shuffle()
                        ->values()
                        ->all(),
                ];
            })->values()->all();

            $request->session()->put('quiz_bajki', [
                'pytania' => $pytania,
                'indeks' => 0,
                'punkty' => 0,
                'start' => time(),
                'koniec' => null,
            ]);
        }

        $gra = $request->session()->get('quiz_bajki');

        if ($gra['indeks'] >= count($gra['pytania'])) {
            return view('wynik-bajki', [
                'punkty' => $gra['punkty'],
                'liczbaPytan' => count($gra['pytania']),
                'gra' => $gra,
            ]);
        }

        return view('bajki', [
            'zagadka' => $gra['pytania'][$gra['indeks']],
            'numer' => $gra['indeks'] + 1,
            'liczbaPytan' => count($gra['pytania']),
            'gra' => $gra,
        ]);
    }

    public function kraj(Request $request)
    {
        if (!$request->session()->has('quiz_kraje')) {
            $pula = ZagadkaKraju::all();

            $pytania = $pula->shuffle()->take(5)->map(function ($zagadka) use ($pula) {
                $bledne = $pula
                    ->pluck('odpowiedz')
                    ->reject(fn ($nazwa) => $nazwa === $zagadka['odpowiedz'])
                    ->shuffle()
                    ->take(3);

                return [
                    'obrazek' => $zagadka['obrazek'],
                    'poprawna' => $zagadka['odpowiedz'],
                    'odpowiedzi' => $bledne
                        ->push($zagadka['odpowiedz'])
                        ->shuffle()
                        ->values()
                        ->all(),
                ];
            })->values()->all();

            $request->session()->put('quiz_kraje', [
                'pytania' => $pytania,
                'indeks' => 0,
                'punkty' => 0,
                'start' => time(),
                'koniec' => null,
            ]);
        }

        $gra = $request->session()->get('quiz_kraje');

        if ($gra['indeks'] >= count($gra['pytania'])) {
            return view('wynik-kraje', [
                'punkty' => $gra['punkty'],
                'liczbaPytan' => count($gra['pytania']),
                'gra' => $gra,
            ]);
        }

        return view('kraj', [
            'zagadka' => $gra['pytania'][$gra['indeks']],
            'numer' => $gra['indeks'] + 1,
            'liczbaPytan' => count($gra['pytania']),
            'gra' => $gra,
        ]);
    }

    public function marki(Request $request)
    {
        if (!$request->session()->has('quiz_marki')) {
            $pula = ZagadkaMarki::all();

            $pytania = $pula->shuffle()->take(5)->map(function ($zagadka) use ($pula) {
                $bledne = $pula
                    ->pluck('odpowiedz')
                    ->reject(fn ($nazwa) => $nazwa === $zagadka['odpowiedz'])
                    ->shuffle()
                    ->take(3);

                return [
                    'obrazek' => $zagadka['obrazek'],
                    'poprawna' => $zagadka['odpowiedz'],
                    'odpowiedzi' => $bledne
                        ->push($zagadka['odpowiedz'])
                        ->shuffle()
                        ->values()
                        ->all(),
                ];
            })->values()->all();

            $request->session()->put('quiz_marki', [
                'pytania' => $pytania,
                'indeks' => 0,
                'punkty' => 0,
                'start' => time(),
                'koniec' => null,
            ]);
        }

        $gra = $request->session()->get('quiz_marki');

        if ($gra['indeks'] >= count($gra['pytania'])) {
            return view('wynik-marki', [
                'punkty' => $gra['punkty'],
                'liczbaPytan' => count($gra['pytania']),
                'gra' => $gra,
            ]);
        }

        return view('marki', [
            'zagadka' => $gra['pytania'][$gra['indeks']],
            'numer' => $gra['indeks'] + 1,
            'liczbaPytan' => count($gra['pytania']),
            'gra' => $gra,
        ]);
    }

    public function zapiszGracza(Request $request)
    {
        $validated = $request->validate([
            'player_name' => ['required', 'string', 'max:30'],
        ]);

        $request->session()->put('player_name', $validated['player_name']);

        return redirect('/kategorie');
    }

    public function sprawdzBajke(Request $request)
    {
        $gra = $request->session()->get('quiz_bajki');

        if (!$gra || $gra['indeks'] >= count($gra['pytania'])) {
            return redirect('/quiz/bajki');
        }

        if (isset($gra['wybrana'])) {
            return redirect('/quiz/bajki');
        }

        $dane = $request->validate([
            'odpowiedz' => ['required', 'integer', 'between:0,3'],
        ]);

        $pytanie = $gra['pytania'][$gra['indeks']];
        $wybrana = $pytanie['odpowiedzi'][(int) $dane['odpowiedz']];

        $gra['wybrana'] = $wybrana;
        $gra['czy_poprawna'] = $wybrana === $pytanie['poprawna'];

        if ($gra['czy_poprawna']) {
            $gra['punkty']++;
        }

        if ($gra['indeks'] === count($gra['pytania']) - 1) {
            $gra['koniec'] = time();
        }

        $request->session()->put('quiz_bajki', $gra);

        return redirect('/quiz/bajki');
    }

    public function nastepnaBajka(Request $request)
    {
        $gra = $request->session()->get('quiz_bajki');

        if ($gra && isset($gra['wybrana'])) {
            $gra['indeks']++;
            unset($gra['wybrana'], $gra['czy_poprawna']);

            $request->session()->put('quiz_bajki', $gra);
        }

        return redirect('/quiz/bajki');
    }

    public function nowaGraBajki(Request $request)
    {
        $request->session()->forget('quiz_bajki');

        return redirect('/quiz/bajki');
    }

    public function sprawdzMarke(Request $request)
    {
        $gra = $request->session()->get('quiz_marki');

        if (!$gra || $gra['indeks'] >= count($gra['pytania'])) {
            return redirect('/quiz/marki');
        }

        if (isset($gra['wybrana'])) {
            return redirect('/quiz/marki');
        }

        $dane = $request->validate([
            'odpowiedz' => ['required', 'integer', 'between:0,3'],
        ]);

        $pytanie = $gra['pytania'][$gra['indeks']];
        $wybrana = $pytanie['odpowiedzi'][(int) $dane['odpowiedz']];

        $gra['wybrana'] = $wybrana;
        $gra['czy_poprawna'] = $wybrana === $pytanie['poprawna'];

        if ($gra['czy_poprawna']) {
            $gra['punkty']++;
        }

        if ($gra['indeks'] === count($gra['pytania']) - 1) {
            $gra['koniec'] = time();
        }

        $request->session()->put('quiz_marki', $gra);

        return redirect('/quiz/marki');
    }

    public function nastepnaMarka(Request $request)
    {
        $gra = $request->session()->get('quiz_marki');

        if ($gra && isset($gra['wybrana'])) {
            $gra['indeks']++;
            unset($gra['wybrana'], $gra['czy_poprawna']);

            $request->session()->put('quiz_marki', $gra);
        }

        return redirect('/quiz/marki');
    }

    public function nowaGraMarki(Request $request)
    {
        $request->session()->forget('quiz_marki');

        return redirect('/quiz/marki');
    }

    public function sprawdzKraj(Request $request)
    {
        $gra = $request->session()->get('quiz_kraje');

        if (!$gra || $gra['indeks'] >= count($gra['pytania'])) {
            return redirect('/quiz/kraj');
        }

        if (isset($gra['wybrana'])) {
            return redirect('/quiz/kraj');
        }

        $dane = $request->validate([
            'odpowiedz' => ['required', 'integer', 'between:0,3'],
        ]);

        $pytanie = $gra['pytania'][$gra['indeks']];
        $wybrana = $pytanie['odpowiedzi'][(int) $dane['odpowiedz']];

        $gra['wybrana'] = $wybrana;
        $gra['czy_poprawna'] = $wybrana === $pytanie['poprawna'];

        if ($gra['czy_poprawna']) {
            $gra['punkty']++;
        }

        if ($gra['indeks'] === count($gra['pytania']) - 1) {
            $gra['koniec'] = time();
        }

        $request->session()->put('quiz_kraje', $gra);

        return redirect('/quiz/kraj');
    }

    public function nastepnyKraj(Request $request)
    {
        $gra = $request->session()->get('quiz_kraje');

        if ($gra && isset($gra['wybrana'])) {
            $gra['indeks']++;
            unset($gra['wybrana'], $gra['czy_poprawna']);

            $request->session()->put('quiz_kraje', $gra);
        }

        return redirect('/quiz/kraj');
    }

    public function nowaGraKraje(Request $request)
    {
        $request->session()->forget('quiz_kraje');

        return redirect('/quiz/kraj');
    }
}