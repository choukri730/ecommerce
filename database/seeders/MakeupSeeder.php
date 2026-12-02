<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MakeupSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguarded(function () {

            // Le panier utilise le premier utilisateur : on s'assure qu'il en existe un.
            if (User::count() === 0) {
                User::create([
                    'name' => 'Client Test',
                    'email' => 'client@example.com',
                    'password' => Hash::make('password'),
                ]);
            }

            $catalogue = [
                'Teint' => [
                    'description' => "Fond de teint, CC crème, anti-cernes et poudres pour un teint uniforme.",
                    'products' => [
                        ['Fond de teint fluide', 'fond-de-teint.jpg', 280, "Fond de teint fluide en flacon dépoli avec pompe. À appliquer en fine couche pour unifier le teint."],
                        ['CC Crème', 'cc-creme.jpg', 220, "Crème colorante en tube, à appliquer au quotidien pour un teint unifié."],
                        ['Anti-cernes', 'anti-cernes.jpg', 160, "Anti-cernes en tube pour camoufler les zones à corriger."],
                        ['Poudre libre', 'poudre-libre.jpg', 190, "Poudre libre en pot pour fixer le maquillage."],
                        ['Poudre compacte', 'poudre-compacte.jpg', 170, "Poudre compacte avec miroir intégré, pratique à glisser dans le sac."],
                        ['Spray fixateur', 'spray-fixateur.jpg', 150, "Spray à vaporiser en dernière étape pour fixer le maquillage."],
                    ],
                ],
                'Joues et contour' => [
                    'description' => "Blush, bronzer, highlighter et contour pour structurer et illuminer le visage.",
                    'products' => [
                        ['Blush', 'blush.jpg', 140, "Blush en poudre orné d'un motif floral, avec miroir intégré."],
                        ['Blush liquide', 'blush-liquide.jpg', 150, "Blush liquide en flacon dépoli, disponible en trois teintes : Peachy Rose, Dusk Pink et Sunkissed Peach."],
                        ['Bronzer', 'bronzer.jpg', 160, "Poudre bronzante au motif soleil pour réchauffer le teint."],
                        ['Highlighter', 'highlighter.jpg', 160, "Enlumineur nacré en boîtier avec miroir, pour illuminer les pommettes."],
                        ['Contour', 'contour.jpg', 150, "Poudre contour mate pour structurer le visage."],
                    ],
                ],
                'Yeux' => [
                    'description' => "Palettes et fards à paupières pour tous les regards.",
                    'products' => [
                        ['Palette Cosmos Intense', 'palette-cosmos-intense.jpg', 320, "Palette de fards à paupières aux teintes vives et métalliques, avec miroir."],
                        ['Palette Cosmos Nude', 'palette-cosmos-nude.jpg', 320, "Palette de fards à paupières aux nuances nude et rosées, mates et nacrées."],
                        ['Fard à paupières Étoile', 'fard-etoile.jpg', 90, "Fard à paupières en pot, teinte cuivrée nacrée, présenté dans son coffret étoilé."],
                    ],
                ],
                'Accessoires' => [
                    'description' => "Pinceaux, éponge, houppette, trousses et accessoires de maquillage.",
                    'products' => [
                        ['Set de pinceaux', 'set-pinceaux.jpg', 250, "Set de sept pinceaux à manche beige et virole dorée rosé, pour le teint et les yeux."],
                        ['Éponge de teint', 'eponge-teint.jpg', 70, "Éponge de maquillage en forme de goutte, pour appliquer les produits teint."],
                        ['Houppette à poudre', 'houppette-poudre.jpg', 60, "Houppette en velours doux avec ruban, pour appliquer la poudre."],
                        ['Recourbe-cils', 'recourbe-cils.jpg', 80, "Recourbe-cils en métal doré rosé avec poignées noires."],
                        ['Trousse de maquillage', 'trousse-maquillage.jpg', 120, "Trousse en velours beige avec zip doré rosé, disponible en trois tailles."],
                    ],
                ],
            ];

            foreach ($catalogue as $categoryName => $data) {
                $category = Category::updateOrCreate(
                    ['name' => $categoryName],
                    ['description' => $data['description']]
                );

                foreach ($data['products'] as [$name, $image, $price, $description]) {
                    Product::updateOrCreate(
                        ['name' => $name],
                        [
                            'description' => $description,
                            'price' => $price,
                            'image' => $image,
                            'category_id' => $category->id,
                        ]
                    );
                }
            }
        });
    }
}
