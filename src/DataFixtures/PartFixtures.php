<?php

namespace App\DataFixtures;

use App\Entity\Part;
use App\Repository\CategoryRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PartFixtures extends Fixture
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        /*$parts = [

            [
                'name' => 'Filtre à huile',
                'reference' => 'FO-001',
                'description' => 'Filtre pour moteur essence',
                'image' => null,
                'quantity' => 13,
                'minQuantity' => 5,
                'provider' => 'Bosch',
                'price' => 15000,
                'category_id' => 1,
            ],

            [
                'name' => 'Plaquettes de frein',
                'reference' => 'PF-002',
                'description' => 'Plaquettes avant haute performance',
                'image' => null,
                'quantity' => 8,
                'minQuantity' => 4,
                'provider' => 'Brembo',
                'price' => 80000,
                'category_id' => 2,
            ],

            [
                'name' => 'Batterie 12V',
                'reference' => 'BAT-003',
                'description' => 'Batterie voiture standard',
                'image' => null,
                'quantity' => 8,
                'minQuantity' => 2,
                'provider' => 'Varta',
                'price' => 250000,
                'category_id' => 3,
            ],

            [
                'name' => 'Amortisseur arrière',
                'reference' => 'AM-004',
                'description' => 'Amortisseur pour suspension arrière',
                'image' => null,
                'quantity' => 10,
                'minQuantity' => 3,
                'provider' => 'Monroe',
                'price' => 120000,
                'category_id' => 4,
            ],

            [
                'name' => 'Radiateur',
                'reference' => 'RAD-005',
                'description' => 'Radiateur moteur complet',
                'image' => null,
                'quantity' => 5,
                'minQuantity' => 2,
                'provider' => 'Valeo',
                'price' => 300000,
                'category_id' => 1,
            ],

            [
                'name' => 'Alternateur',
                'reference' => 'ALT-006',
                'description' => 'Alternateur 120A',
                'image' => null,
                'quantity' => 4,
                'minQuantity' => 2,
                'provider' => 'Denso',
                'price' => 350000,
                'category_id' => 5,
            ],

            [
                'name' => 'Disque de frein',
                'reference' => 'DF-007',
                'description' => 'Disque ventilé avant',
                'image' => null,
                'quantity' => 12,
                'minQuantity' => 4,
                'provider' => 'Brembo',
                'price' => 90000,
                'category_id' => 2,
            ],

            [
                'name' => 'Filtre à air',
                'reference' => 'FA-008',
                'description' => 'Filtre moteur haute qualité',
                'image' => null,
                'quantity' => 20,
                'minQuantity' => 5,
                'provider' => 'Mann Filter',
                'price' => 20000,
                'category_id' => 1,
            ],

            [
                'name' => 'Compresseur climatisation',
                'reference' => 'CLIM-009',
                'description' => 'Compresseur pour système AC',
                'image' => null,
                'quantity' => 3,
                'minQuantity' => 1,
                'provider' => 'Delphi',
                'price' => 450000,
                'category_id' => 8,
            ],

            [
                'name' => 'Bougie d’allumage',
                'reference' => 'BA-010',
                'description' => 'Bougie standard moteur essence',
                'image' => null,
                'quantity' => 30,
                'minQuantity' => 10,
                'provider' => 'NGK',
                'price' => 10000,
                'category_id' => 3,
            ],

            [
                'name' => 'Filtre à huile diesel',
                'reference' => 'FO-011',
                'description' => 'Filtre à huile pour moteur diesel',
                'image' => null,
                'quantity' => 5,
                'minQuantity' => 2,
                'provider' => 'Toyota',
                'price' => 18000,
                'category_id' => 1,
            ],

            [
                'name' => 'Courroie de distribution',
                'reference' => 'CD-012',
                'description' => 'Courroie moteur renforcée',
                'image' => null,
                'quantity' => 6,
                'minQuantity' => 2,
                'provider' => 'Gates',
                'price' => 120000,
                'category_id' => 1,
            ],

            [
                'name' => 'Pompe à eau',
                'reference' => 'PE-013',
                'description' => 'Pompe de refroidissement moteur',
                'image' => null,
                'quantity' => 7,
                'minQuantity' => 3,
                'provider' => 'Valeo',
                'price' => 95000,
                'category_id' => 1,
            ],

            [
                'name' => 'Capteur ABS',
                'reference' => 'ABS-014',
                'description' => 'Capteur système antiblocage',
                'image' => null,
                'quantity' => 10,
                'minQuantity' => 4,
                'provider' => 'Bosch',
                'price' => 70000,
                'category_id' => 5,
            ],

            [
                'name' => 'Injecteur diesel',
                'reference' => 'INJ-015',
                'description' => 'Injecteur haute pression',
                'image' => null,
                'quantity' => 4,
                'minQuantity' => 2,
                'provider' => 'Denso',
                'price' => 180000,
                'category_id' => 5,
            ],

            [
                'name' => 'Silencieux échappement',
                'reference' => 'SE-016',
                'description' => 'Silencieux arrière',
                'image' => null,
                'quantity' => 3,
                'minQuantity' => 1,
                'provider' => 'Walker',
                'price' => 150000,
                'category_id' => 6,
            ],

            [
                'name' => 'Ventilateur radiateur',
                'reference' => 'VR-017',
                'description' => 'Ventilateur de refroidissement',
                'image' => null,
                'quantity' => 5,
                'minQuantity' => 2,
                'provider' => 'Valeo',
                'price' => 110000,
                'category_id' => 1,
            ],

            [
                'name' => 'Maître-cylindre frein',
                'reference' => 'MCF-018',
                'description' => 'Maître cylindre hydraulique',
                'image' => null,
                'quantity' => 4,
                'minQuantity' => 2,
                'provider' => 'Brembo',
                'price' => 130000,
                'category_id' => 2,
            ],

            [
                'name' => 'Rotule de suspension',
                'reference' => 'RS-019',
                'description' => 'Rotule direction avant',
                'image' => null,
                'quantity' => 9,
                'minQuantity' => 3,
                'provider' => 'Lemförder',
                'price' => 60000,
                'category_id' => 4,
            ],

            [
                'name' => 'Huile moteur 5W40',
                'reference' => 'HM-020',
                'description' => 'Huile synthétique 5W40 - 5L',
                'image' => null,
                'quantity' => 25,
                'minQuantity' => 10,
                'provider' => 'Total',
                'price' => 120000,
                'category_id' => 7,
            ],

        ];

        foreach ($parts as $data) {

            $part = new Part();

            $category = $this->categoryRepository
                ->find($data['category_id']);

            $part->setName($data['name']);
            $part->setReference($data['reference']);
            $part->setDescription($data['description']);
            $part->setImage($data['image']);
            $part->setQuantity($data['quantity']);
            $part->setMinQuantity($data['minQuantity']);
            $part->setProvider($data['provider']);
            $part->setPrice($data['price']);
            $part->setCategory($category);

            $manager->persist($part);
        }

        $manager->flush();*/
    }
}
