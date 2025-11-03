<?php

namespace Database\Seeders;

use App\Models\Wine;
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
                "description" => "Le Flor de Vetus est un représentant puissant et authentique de la région de Toro. Le cépage Tinta de Toro (Tempranillo local), cultivé à de faibles rendements, donne naissance à un vin d'une structure et d'une profondeur remarquables. La famille Antón applique des valeurs intemporelles, des méthodes de vinification véganes et des pratiques biologiques. L'élevage a lieu dans des fûts de chêne français et américain.",
                "country" => "Espagne",
                "producer" => "Bodegas Vetus",
                "alcohol_volume" => "14.5%",
                "aging" => "9 Mois en Barrique",
                "viticulture" => "Traditionnelle",
                "tasting_notice" => "Rouge cerise intense, presque impénétrable. Complexe et délicieusement multidimensionnel déjà au nez, avec des notes exubérantes de cerises noires juteuses, sur des touches de thym séché et de viande grillée, ainsi qu'un soupçon de grains de poivre et des nuances délicatement fumées de la barrique. La bouche est puissante et presque opulente, tout en restant remarquablement équilibrée et raffinée: fruits mûrs et nuances épicées d'herbes méditerranéennes se développent sur une texture ample et crémeuse, tandis que les tannins délicats lui confèrent structure et profondeur. L'élégance, inhabituelle pour la région, se poursuit jusque dans la finale persistante et harmonieuse. Un Toro expressif et plein de charme, qui offre déjà beaucoup de plaisir à la dégustation.",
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
                "description" => "L'Amarone De Roari, produit à partir de Corvina et de Rondinella, fait partie des premiers Amarone proposés aux clients Mövenpick. Gianmaria Righetti, propriétaire et œnologue du petit domaine, élabore un Amarone élégant et fruité avec un bon potentiel de garde.",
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
                "tasting_notice" => "L'attaque douce et onctueuse fait place aux arômes explosifs d'amarone, avec des nuances de framboises et d'airelles, un souffle de zeste d'orange, et des notes toastées de caramel et chocolat au lait. Les tannins mûrs soutiennent une longue finale."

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
            [
                "name" => "Rigoccioli",
                "description" => "Malgré toute sa tradition, Carmignano est une région peu considérée dans le paysage viticole toscan. Eduardo Ceri a reconnu le potentiel du domaine familial et a commencé à produire ses propres vins, établissant Carmignano aux côtés du Chianti et du Brunello.",
                "country" => "Italie",
                "producer" => "Tenuta Ceri",
                "alcohol_volume" => "14.5%",
                "aging" => "12 Mois en Foudre",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "2035",
                "grape_varieties" => "90% Sangiovese, 10% Cabernet Sauvignon",
                "pairings" => "Filet de bœuf grillé, carré d'agneau braisé, polenta poêlée aux champignons, Bistecca alla Fiorentina, ribollita, épaule de porc.",
                "serving_temp" => "15-17°C",
                "color" => "Rouge rubis intense aux accents grenat",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Nez complexe aux notes de groseilles rouges, mûres, lavande, épices exotiques et moka. Attaque veloutée suivie d'un fruité impressionnant de sangiovese et cabernet sauvignon, avec tannins mûrs et souples, menant à une finale persistante et dynamique."
            ],
            [
                "name" => "Château d'Altugnac",
                "description" => "Le Château d'Antugnac se trouve à Limoux, au cœur de la haute vallée de l'Aude. Les vignobles, situés entre 300 et 500 mètres d'altitude, bénéficient de sols argilo-calcaires légers et caillouteux. Protégée par les Pyrénées, la région profite d'un climat méditerranéen à influence océanique. Avec sa structure souple et onctueuse, son style évoque les vins blancs de Bourgogne, puissants et légèrement boisés.",
                "country" => "France",
                "producer" => "Limoux AOP",
                "alcohol_volume" => "13.5%",
                "aging" => "10 Mois en Barrique",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "À l'apogée",
                "grape_varieties" => "100% Chardonnay",
                "pairings" => "Filet de veau aux morilles, viandes blanches en sauce, coquilles St-Jacques gratinées, poisson poêlé, sushis, jambon en croûte, légumes grillés, soufflés.",
                "serving_temp" => "9-12°C",
                "color" => "Jaune lumineux aux reflets verts",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Séduisant bouquet marqué par les fruits jaunes et herbes des prés. Bouche ample, juteuse et puissante, avec arômes de poire mûre, coing, ananas, nuances de menthe citronnée, miel de fleurs, brioche et subtile touche toastée de noisette."
            ],
            [
                "name" => "Compleo Cuvée Noire",
                "description" => "Ce vin rouge suisse de la Staatskellerei Zürich apporte de la couleur dans le verre et sur la table. Chaque bouteille revêt un coloris différent, reflétant l'originalité de cette édition limitée. Fruité, équilibré et légèrement épicé, il s'adapte à de nombreux mets, des barbecues aux salades raffinées, en passant par l'apéritif.",
                "country" => "Suisse",
                "producer" => "Vin de Pays Suisse",
                "alcohol_volume" => "13.0%",
                "aging" => "7 Mois en Foudre",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "2030",
                "grape_varieties" => "51% Pinot Noir, 40% Gamaret, 9% Cornalin",
                "pairings" => "Escalopes de chevreuil, côtelettes de veau, émincé de veau à la zurichoise, filet Wellington, tartare, fromages à pâte mi-dure, fondue chinoise.",
                "serving_temp" => "15-17°C",
                "color" => "Rouge rubis légèrement translucide",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Nez aux notes de fruits rouges et fleurs, cerises et framboises, avec une touche de nougat et chocolat au lait. Bouche fruitée avec arômes de fraises des bois, épices douces et tannins délicatement intégrés, finale harmonieuse et pleine de caractère."

            ],
            [
                "name" => "Livrone",
                "description" => "Avec le Livrone, l'oenologue Christian Coco du domaine Poggio al Tesoro signe un assemblage flatteur. Élevé en barrique, ce vin rouge aux multiples facettes combine équilibre et accessibilité grâce au Merlot, tandis que le Cabernet Sauvignon lui apporte droiture et caractère.",
                "country" => "Italie",
                "producer" => "Poggio al Tesoro",
                "alcohol_volume" => "14.0%",
                "aging" => "12 Mois en Barrique",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "2033",
                "grape_varieties" => "60% Merlot, 40% Cabernet Sauvignon",
                "pairings" => "Entrées, pâtés maison ou terrines de gibier, sauces brunes aux champignons, mets braisés, volailles à chair rouge (canard ou pintade), steaks, grillades, fromages à pâte mi-dure ou dure (sbrinz ou fromage d'alpage).",
                "serving_temp" => "15-17°C",
                "color" => "Rouge rubis foncé",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Nez dynamique aux fruits rouges et noirs, cerises mûres, prunes et gelée de mûres avec touches de chocolat au lait et nougat. Bouche riche et souple, notes toastées de moka et truffe au chocolat, sur un souffle d'épices, finale intense, juteuse et persistante."
            ],
            [
                "name" => "Livrone",
                "description" => "Avec le Livrone, l'oenologue Christian Coco du domaine Poggio al Tesoro signe un assemblage flatteur. Élevé en barrique, ce vin rouge aux multiples facettes combine équilibre et accessibilité grâce au Merlot, tandis que le Cabernet Sauvignon lui apporte droiture et caractère.",
                "country" => "Italie",
                "producer" => "Poggio al Tesoro",
                "alcohol_volume" => "14.0%",
                "aging" => "12 Mois en Barrique",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "2033",
                "grape_varieties" => "60% Merlot, 40% Cabernet Sauvignon",
                "pairings" => "Entrées, pâtés maison ou terrines de gibier, sauces brunes aux champignons, mets braisés, volailles à chair rouge (canard ou pintade), steaks, grillades, fromages à pâte mi-dure ou dure (sbrinz ou fromage d'alpage).",
                "serving_temp" => "15-17°C",
                "color" => "Rouge rubis foncé",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Nez dynamique aux fruits rouges et noirs, cerises mûres, prunes et gelée de mûres avec touches de chocolat au lait et nougat. Bouche riche et souple, notes toastées de moka et truffe au chocolat, sur un souffle d'épices, finale intense, juteuse et persistante."
            ],
            [
                "name" => "Compleo Cuvée Blanc",
                "description" => "L'un des vins blancs les plus populaires de la Staatskellerei Zürich, très équilibré et fruité, accompagnant à merveille salades, plats froids et poissons d'eau douce.",
                "country" => "Suisse",
                "producer" => "Staatskellerei Zürich",
                "alcohol_volume" => "13.0%",
                "aging" => "5 Mois en Cuve inox",
                "viticulture" => "Traditionnelle",
                "drinkable_until" => "À l'apogée",
                "grape_varieties" => "90% Pinot Gris, 10% Chardonnay",
                "pairings" => "Fondue au fromage, raclette, risotto aux champignons, poissons d'eau douce rôtis, plats de volaille avec sauces claires, cuisine asiatique.",
                "serving_temp" => "8-10°C",
                "color" => "Jaune moyen aux accents dorés",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Nez aromatique avec camomille, poivre blanc, notes florales et touches d'ananas, mirabelles et Golden Delicious. Bouche opulente aux fruits jaunes, melon, citron vert et menthe citronnée, finale élégante et persistante."
            ],
            [
                "name" => "SETAPURA",
                "description" => "Setapura Prosecco Brut DOC nous transporte dans l'Italie des années 60, frais, vivant et élégant, avec une fine perlage et des notes de citron. Certifié bio, vegan et plein de caractère, il accompagne l'apéritif et les plats de poisson raffinés.",
                "country" => "Italie",
                "producer" => "Perlage",
                "alcohol_volume" => "11.0%",
                "aging" => "2 Mois en Cuve inox",
                "viticulture" => "Bio. Certification bio: IT BIO 002 5127",
                "drinkable_until" => "À l'apogée",
                "grape_varieties" => "85% Glera, 15% Pinot Noir",
                "pairings" => "Apéritif, amuse-gueule, entrées raffinées, poissons, viandes blanches, fromages frais, brie bien fait, viennoiseries.",
                "serving_temp" => "6-10°C",
                "color" => "Jaune clair",
                "year" => "",
                "price" => "",
                "tasting_notice" => "Bouquet délicat de citron, menthe et amande, touches de pomme claire. Bouche élégante avec notes de pomme et d'ananas, mousse douce, équilibre parfait, finale fraîche et persistante."

            ]
        ];

        Wine::insert($wines);
    }
}
