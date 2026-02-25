<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            'Informatique' => [
                ['Ordinateur Portable', 799.99, 'Laptop 15 pouces, 8GB RAM, 256GB SSD'],
                ['Souris sans fil', 29.99, 'Souris ergonomique Bluetooth'],
                ['Clavier mécanique', 89.99, 'Clavier rétroéclairé USB'],
                ['Écran 24"', 249.99, 'Moniteur Full HD IPS'],
                ['Webcam HD', 59.99, '1080p, microphone intégré'],
            ],
            'Téléphonie' => [
                ['Smartphone Android', 399.99, '128GB, 6.5 pouces'],
                ['Coque de protection', 14.99, 'Silicone anti-choc'],
                ['Chargeur rapide', 24.99, 'USB-C 65W'],
                ['Écouteurs Bluetooth', 49.99, 'Autonomie 30h'],
            ],
            'Bureautique' => [
                ['Stylo bille (lot 10)', 5.99, 'Encre bleue'],
                ['Cahier A4', 3.99, '100 pages quadrillées'],
                ['Agrafeuse', 12.99, 'Capacité 20 feuilles'],
                ['Post-it (lot 5)', 8.99, '5 couleurs, 100 feuilles/bloc'],
            ],
            'Mobilier' => [
                ['Chaise de bureau', 149.99, 'Ergonomique, accoudoirs réglables'],
                ['Bureau réglable', 299.99, 'Hauteur ajustable 60-120cm'],
                ['Lampe de bureau LED', 39.99, 'Intensité et température réglables'],
            ],
            'Consommables' => [
                ['Cartouche encre noire', 19.99, 'Compatible HP/Canon'],
                ['Ramette papier A4', 6.99, '500 feuilles 80g'],
                ['Toner laser', 34.99, 'Rendement 2000 pages'],
            ],
        ];

        foreach ($data as $nomCategorie => $produits) {
            $categorie = new Categorie();
            $categorie->setNom($nomCategorie);
            $categorie->setDescription('Catégorie ' . $nomCategorie);
            $manager->persist($categorie);

            foreach ($produits as [$nom, $prix, $description]) {
                $produit = new Produit();
                $produit->setNom($nom);
                $produit->setPrix((string) $prix);
                $produit->setDescription($description);
                $produit->setCategorie($categorie);
                $manager->persist($produit);
            }
        }

        $manager->flush();
    }
}
