<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CustomerFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        
        /*$customers = [

            [
                'type' => 'particulier',
                'firstname' => 'Aina',
                'lastname' => 'Rakoto',
                'phone' => '+261 34 01 000 01',
                'email' => 'aina.rakoto@example.com',
                'address' => 'Antananarivo',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Maria',
                'lastname' => 'Silva',
                'phone' => '+261 34 05 000 03',
                'email' => 'maria.silva@example.com',
                'address' => 'Lot H52 Ter Ambatomena',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'Sophie',
                'lastname' => 'Martin',
                'phone' => '+261 34 50 000 05',
                'email' => 'sophie.martin@example.com',
                'address' => 'Lot 3L86 Ankatso',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'FID',
                'lastname' => '',
                'phone' => '+261 34 03 000 05',
                'email' => 'dir.fnr@fid.mg',
                'address' => 'Lot 3L86 Anosy',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Paul',
                'lastname' => 'Randria',
                'phone' => '+26134 40 426 04',
                'email' => 'paul.randria@example.com',
                'address' => 'Lot 2B70 Itaosy',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Jean',
                'lastname' => 'Rakoto',
                'phone' => '+261 34 12 345 67',
                'email' => 'jean.rakoto@gmail.com',
                'address' => 'Antananarivo',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Marie',
                'lastname' => 'Rabe',
                'phone' => '+261 33 98 765 43',
                'email' => 'marie.rabe@gmail.com',
                'address' => 'Mahamasina',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'Auto',
                'lastname' => 'Service Mada',
                'phone' => '+261 32 11 122 33',
                'email' => 'contact@autoservice.mg',
                'address' => 'Ankorondrano',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Paul',
                'lastname' => 'Andrianina',
                'phone' => '+261 34 55 566 77',
                'email' => 'paul.andrianina@gmail.com',
                'address' => 'Ivandry',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Luc',
                'lastname' => 'Randria',
                'phone' => '+261 33 22 233 44',
                'email' => 'luc.randria@gmail.com',
                'address' => 'Talatamaty',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Hery',
                'lastname' => 'Rasoa',
                'phone' => '+261 32 99 887 76',
                'email' => 'hery.rasoa@gmail.com',
                'address' => 'Ambohidratrimo',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'Garage',
                'lastname' => 'Express',
                'phone' => '+261 34 45 678 90',
                'email' => 'garage.express@mg.com',
                'address' => 'Tanjombato',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Toky',
                'lastname' => 'Ravelomanana',
                'phone' => '+261 034 22 255 66',
                'email' => 'toky@gmail.com',
                'address' => 'Analakely',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'Transport',
                'lastname' => 'Mada',
                'phone' => '+261 32 55 667 78',
                'email' => 'transport@mada.com',
                'address' => 'Anosizato',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Tiana',
                'lastname' => 'Rakotovao',
                'phone' => '+261 34 66 778 89',
                'email' => 'tiana@gmail.com',
                'address' => 'Andavamamba',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Naina',
                'lastname' => 'Ratsimbazafy',
                'phone' => '+261 33 11 223 34',
                'email' => 'naina@gmail.com',
                'address' => 'Ankazomanga',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Kanto',
                'lastname' => 'Rasolofoniaina',
                'phone' => '+261 32 22 334 45',
                'email' => 'kanto@gmail.com',
                'address' => 'Mahazo',
            ],

            [
                'type' => 'entreprise',
                'firstname' => 'Logistique',
                'lastname' => 'Pro',
                'phone' => '+261 34 33 445 56',
                'email' => 'logistique@pro.mg',
                'address' => 'Ivato',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Hanta',
                'lastname' => 'Razanajatovo',
                'phone' => '+261 33 99 887 76',
                'email' => 'hanta@gmail.com',
                'address' => 'Antsakaviro',
            ],

            [
                'type' => 'particulier',
                'firstname' => 'Feno',
                'lastname' => 'Ramiandrasoa',
                'phone' => '+261 32 88 776 65',
                'email' => 'feno@gmail.com',
                'address' => 'Ankadifotsy',
            ],

        ];

        foreach ($customers as $data) {

            $customer = new Customer();

            $customer->setType($data['type']);
            $customer->setFirstname($data['firstname']);
            $customer->setLastname($data['lastname']);
            $customer->setPhone($data['phone']);
            $customer->setEmail($data['email']);
            $customer->setAddress($data['address']);

            $manager->persist($customer);
        }

        $manager->flush();*/
    }
}
