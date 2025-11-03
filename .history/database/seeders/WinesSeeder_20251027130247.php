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
        'tasting_notes'=>"Rouge cerise intense, presque impénétrable. Complexe et délicieusement multidimensionnel
déjà au nez, avec des notes exubérantes de cerises noires juteuses, sur des touches de thym
séché et de viande grillée, ainsi qu'un soupçon de grains de poivre et des nuances
délicatement fumées de la barrique. La bouche est puissante et presque opulente, tout en
restant remarquablement équilibrée et raffinée: fruits mûrs et nuances épicées d'herbes
méditerranéennes se développent sur une texture ample et crémeuse, tandis que les tannins
délicats lui confèrent structure et profondeur. L'élégance, inhabituelle pour la région, se
poursuit jusque dans la finale persistante et harmonieuse. Un Toro expressif et plein de
charme, qui offre déjà beaucoup de plaisir à la dégustation.",
        'type',
        'origin_country',
        'producer',
        'alcohol' => "14.5"]
        ]
    }
}
