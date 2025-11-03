<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wines = [
            [ 'name' => 'Flor de Vetus Tinto',
        'subtitle' => 'Toro DO, Bodegas Vetus',
        'description' => "Le Flor de Vetus est un représentant puissant et authentique de la région de Toro. Le cépage
Tinta de Toro (Tempranillo local), cultivé à de faibles rendements, donne naissance à un vin
d'une structure et d'une profondeur remarquables. La famille Antón, qui réussit aussi bien
dans la restauration que dans la viticulture, applique des valeurs intemporelles, des
méthodes de vinification véganes et des pratiques biologiques. L'élevage a lieu dans des fûts
de chêne français et américain.",
        'tasting_notes',
        'type',
        'origin_country',
        'producer',
        'alcohol']
        ]
    }
}
