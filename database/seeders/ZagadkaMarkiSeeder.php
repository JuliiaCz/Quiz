<?php

namespace Database\Seeders;

use App\Models\ZagadkaMarki;
use Illuminate\Database\Seeder;

class ZagadkaMarkiSeeder extends Seeder
{
    public function run(): void
    {
        $marki = [
            ['obrazek' => 'images/marki/apple.png', 'odpowiedz' => 'Apple'],
            ['obrazek' => 'images/marki/bp.png', 'odpowiedz' => 'BP'],
            ['obrazek' => 'images/marki/mc.png', 'odpowiedz' => 'McDonald’s'],
            ['obrazek' => 'images/marki/monster.png', 'odpowiedz' => 'Monster Energy'],
            ['obrazek' => 'images/marki/nike.png', 'odpowiedz' => 'Nike'],
            ['obrazek' => 'images/marki/pepsi.png', 'odpowiedz' => 'Pepsi'],
            ['obrazek' => 'images/marki/rolex.png', 'odpowiedz' => 'Rolex'],
            ['obrazek' => 'images/marki/spotify.png', 'odpowiedz' => 'Spotify'],
            ['obrazek' => 'images/marki/starbucks.png', 'odpowiedz' => 'Starbucks'],
            ['obrazek' => 'images/marki/xbox.png', 'odpowiedz' => 'Xbox'],
        ];

        foreach ($marki as $marka) {
            ZagadkaMarki::updateOrCreate(
                ['obrazek' => $marka['obrazek']],
                ['odpowiedz' => $marka['odpowiedz']]
            );
        }
    }
}