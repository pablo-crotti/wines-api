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
            [
                "name" => "Flor de Vetus Tinto",
                "description" => "Le Flor de Vetus est un représentant puissant et authentique de la région de Toro. Le cépage Tinta de Toro (Tempranillo local), cultivé à de faibles rendements, donne naissance à un vin d’une structure et d’une profondeur remarquables. La famille Antón applique des valeurs intemporelles, des méthodes de vinification véganes et des pratiques biologiques. L’élevage a lieu dans des fûts de chêne français et américain.",
                "country" => "Espagne",
                "producer" => "Bodegas Vetus",
                "alcohol_volume" => "14.5%",
                "aging" => "9 Mois en Barrique",
                "viticulture" => "Traditionnelle",
                "tasting_notice" => "Rouge cerise intense, presque impénétrable. Complexe et délicieusement multidimensionnel déjà au nez, avec des notes exubérantes de cerises noires juteuses, sur des touches de thym séché et de viande grillée, ainsi qu’un soupçon de grains de poivre et des nuances délicatement fumées de la barrique. La bouche est puissante et presque opulente, tout en restant remarquablement équilibrée et raffinée: fruits mûrs et nuances épicées d’herbes méditerranéennes se développent sur une texture ample et crémeuse, tandis que les tannins délicats lui confèrent structure et profondeur. L’élégance, inhabituelle pour la région, se poursuit jusque dans la finale persistante et harmonieuse. Un Toro expressif et plein de charme, qui offre déjà beaucoup de plaisir à la dégustation.",
                "drinkable_until" => "2028",
                "grape_varieties" => "100% Tinta de Toro",
                "pairings" => "Entrées, pâtés maison ou terrines de gibier, sauces brunes aux champignons, mets braisés, volailles à chair rouge (canard ou pintade), steaks, grillades, fromages à pâte mi-dure ou dure (sbrinz ou fromage d'alpage).",
                "serving_temp" => "15-17°C",
                "color" => "Rouge cerise intense",
                "year" => "",
                "price" => "23"

            ],
        ];
    }
}
