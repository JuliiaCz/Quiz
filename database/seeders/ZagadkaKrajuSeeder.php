<?php

namespace Database\Seeders;

use App\Models\ZagadkaKraju;
use Illuminate\Database\Seeder;

class ZagadkaKrajuSeeder extends Seeder
{
    public function run(): void
    {
        $kraje = [
            ['obrazek' => 'images/kraje/austria.png', 'odpowiedz' => 'Austria'],
            ['obrazek' => 'images/kraje/niemcy.png', 'odpowiedz' => 'Niemcy'],
            ['obrazek' => 'images/kraje/polska.png', 'odpowiedz' => 'Polska'],
            ['obrazek' => 'images/kraje/anglia.png', 'odpowiedz' => 'Wielka Brytania'],
            ['obrazek' => 'images/kraje/francja.png', 'odpowiedz' => 'Francja'],
            ['obrazek' => 'images/kraje/brazylia.png', 'odpowiedz' => 'Brazylia'],
            ['obrazek' => 'images/kraje/wlochy.png', 'odpowiedz' => 'Włochy'],
            ['obrazek' => 'images/kraje/japonia.png', 'odpowiedz' => 'Japonia'],
            ['obrazek' => 'images/kraje/holandia.png', 'odpowiedz' => 'Niderlandy'],
            ['obrazek' => 'images/kraje/tajlandia.png', 'odpowiedz' => 'Tajlandia'],
        ];

        foreach ($kraje as $kraj) {
            ZagadkaKraju::updateOrCreate(
                ['obrazek' => $kraj['obrazek']],
                ['odpowiedz' => $kraj['odpowiedz']]
            );
        }
    }
}