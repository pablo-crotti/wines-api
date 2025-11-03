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
            [
                "name" => "Amarone Valpolicella",
                "description" => "L’Amarone De Roari, produit à partir de Corvina et de Rondinella, fait partie des premiers Amarone proposés aux clients Mövenpick. Gianmaria Righetti, propriétaire et œnologue du petit domaine, élabore un Amarone élégant et fruité avec un bon potentiel de garde.",
                "country" => "Italie",
                "producer" => "De Roari",
                "alcohol_volume" => "15.5%",
                "aging" => "",
                "viticulture" => "",
                "drinkable_until" => "2034",
                "grape_varieties" => "Corvina, Rondinella",
                "pairings" => "Viande rouge (tartare, ragoût de bœuf, rack d'agneau), brochettes grillées, bar au grill, foie et plats en daube.",
                "serving_temp" => "16-18°C",
                "color" => "Rouge rubis saturé aux reflets grenat",
                "year" => "",
                "price" => "",
                "tasting_notice" => "L’attaque douce et onctueuse fait place aux arômes explosifs d’amarone, avec des nuances de framboises et d’airelles, un souffle de zeste d’orange, et des notes toastées de caramel et chocolat au lait. Les tannins mûrs soutiennent une longue finale."

            ],
            [
                "name" => "La Grange St-Martin Rouge",
                "description" => "Autour du village de Châteauneuf-du-Pape, dans le sud de la vallée du Rhône, les vignes trouvent d'excellents sols (cailloux, argile, sable et argile rouge) qui favorisent l'épanouissement optimal des raisins. La famille Perrin pratique la viticulture depuis cinq générations avec le plus grand respect de la nature. Un vin traditionnel pour tous les jours.",
                "country" => "France",
                "producer" => "Famille Perrin",
                "alcohol_volume" => "14.0%",
                "aging" => "12 Mois en Cuve inox",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "2029",
                "grape_varieties" => "60% Grenache, 20% Syrah, 20% Mourvèdre",
                "pairings" => "Escalopes de porc, salaisons (jambon de Bayonne), cassoulet, crêpes salées (ratatouille, épinard, speck), pain de viande, camembert, pique-niques estivaux, pizzas ou pâtes.",
                "serving_temp" => "15-17°C",
                "color" => "Pourpre intense et lumineux",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Bouquet aux notes de baies noires, touches toastées, herbes de Provence et poivre. Bouche fruitée, fondante et ample. Cassis, cerises noires et autres baies se marient au thym et aux herbes sauvages, avec des tannins tendres et veloutés et une longue finale."

            ],
            []
        ];
    }
}
