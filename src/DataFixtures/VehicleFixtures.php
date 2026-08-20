<?php

namespace App\DataFixtures;

use App\Entity\Vehicle;
use App\Repository\CustomerRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VehicleFixtures extends Fixture
{
    public function __construct(private CustomerRepository $customerRepository) 
    {

    }

    public function load(ObjectManager $manager): void
    {
        /*$vehicles = [

            [
                'brand' => 'Citroën',
                'model' => 'C4',
                'number' => '083FBK',
                'year' => 2005,
                'color' => 'Gris',
                'fuelType' => 'Diesel',
                'mileage' => 185000,
                'vin' => 'VF7ABCDEF12345678',
                'engineNumber' => 'ENG123456CIT',
                'insuranceExpiryDate' => '2026-09-15',
                'lastServiceDate' => '2025-12-10',
                'status' => 'active',
                'customer_id' => 1,
            ],

            [
                'brand' => 'Volkswagen',
                'model' => 'Passat',
                'number' => '566ZKA',
                'year' => 2000,
                'color' => 'Noir',
                'fuelType' => 'Essence',
                'mileage' => 240000,
                'vin' => 'WVWZZZ3BZYE123456',
                'engineNumber' => 'ENG987654VW',
                'insuranceExpiryDate' => '2026-06-20',
                'lastServiceDate' => '2025-11-05',
                'status' => 'active',
                'customer_id' => 2,
            ],

            [
                'brand' => 'Renault',
                'model' => 'Megane',
                'number' => '4568TAK',
                'year' => 2009,
                'color' => 'Rouge',
                'fuelType' => 'Diesel',
                'mileage' => 165000,
                'vin' => 'VF1BZ1V0641234567',
                'engineNumber' => 'ENG321654RN',
                'insuranceExpiryDate' => '2026-08-10',
                'lastServiceDate' => '2026-01-22',
                'status' => 'active',
                'customer_id' => 6,
            ],

            [
                'brand' => 'Toyota',
                'model' => 'Yaris',
                'number' => '1234TAA',
                'year' => 2018,
                'color' => 'Blanc',
                'fuelType' => 'Essence',
                'mileage' => 85000,
                'vin' => 'JTDBT923451234567',
                'engineNumber' => 'ENG001',
                'insuranceExpiryDate' => '2026-12-01',
                'lastServiceDate' => '2025-10-01',
                'status' => 'active',
                'customer_id' => 7,
            ],

            [
                'brand' => 'Hyundai',
                'model' => 'i10',
                'number' => '5678TBB',
                'year' => 2020,
                'color' => 'Gris',
                'fuelType' => 'Essence',
                'mileage' => 40000,
                'vin' => 'KMHCT41AABU123456',
                'engineNumber' => 'ENG002',
                'insuranceExpiryDate' => '2026-06-15',
                'lastServiceDate' => '2025-08-20',
                'status' => 'active',
                'customer_id' => 9,
            ],

            [
                'brand' => 'Kia',
                'model' => 'Rio',
                'number' => '3456TBD',
                'year' => 2021,
                'color' => 'Rouge',
                'fuelType' => 'Essence',
                'mileage' => 30000,
                'vin' => 'KNADC514BC6123456',
                'engineNumber' => 'ENG004',
                'insuranceExpiryDate' => '2026-03-20',
                'lastServiceDate' => '2025-07-15',
                'status' => 'active',
                'customer_id' => 10,
            ],

            [
                'brand' => 'Suzuki',
                'model' => 'Swift',
                'number' => '5566TAH',
                'year' => 2019,
                'color' => 'Rouge',
                'fuelType' => 'Essence',
                'mileage' => 60000,
                'vin' => 'JSAAZC83S00123456',
                'engineNumber' => 'ENG008',
                'insuranceExpiryDate' => '2026-04-10',
                'lastServiceDate' => '2025-08-01',
                'status' => 'active',
                'customer_id' => 11,
            ],

            [
                'brand' => 'Mazda',
                'model' => 'CX-5',
                'number' => '9900TAJ',
                'year' => 2021,
                'color' => 'Gris',
                'fuelType' => 'Essence',
                'mileage' => 25000,
                'vin' => 'JMZKF2W7A01234567',
                'engineNumber' => 'ENG010',
                'insuranceExpiryDate' => '2026-08-01',
                'lastServiceDate' => '2025-09-01',
                'status' => 'active',
                'customer_id' => 13,
            ],

            [
                'brand' => 'Dacia',
                'model' => 'Logan',
                'number' => '6666TAP',
                'year' => 2018,
                'color' => 'Blanc',
                'fuelType' => 'Essence',
                'mileage' => 70000,
                'vin' => 'UU1LSDABH12345678',
                'engineNumber' => 'ENG016',
                'insuranceExpiryDate' => '2026-03-01',
                'lastServiceDate' => '2025-06-01',
                'status' => 'active',
                'customer_id' => 15,
            ],

            [
                'brand' => 'Nissan',
                'model' => 'X-Trail',
                'number' => '7777TAC',
                'year' => 2020,
                'color' => 'Rouge',
                'fuelType' => 'Essence',
                'mileage' => 50000,
                'vin' => 'JN1TBNT32U0123456',
                'engineNumber' => 'ENG017',
                'insuranceExpiryDate' => '2026-12-01',
                'lastServiceDate' => '2025-10-01',
                'status' => 'active',
                'customer_id' => 19,
            ],

        ];

        foreach ($vehicles as $data) {

            $vehicle = new Vehicle();

            $customer = $this->customerRepository
                ->find($data['customer_id']);

            $vehicle->setBrand($data['brand']);
            $vehicle->setModel($data['model']);
            $vehicle->setNumber($data['number']);
            $vehicle->setYear($data['year']);
            $vehicle->setColor($data['color']);
            $vehicle->setFuelType($data['fuelType']);
            $vehicle->setMileage($data['mileage']);
            $vehicle->setVin($data['vin']);
            $vehicle->setEngineNumber($data['engineNumber']);
            $vehicle->setInsuranceExpiryDate(
                new \DateTime($data['insuranceExpiryDate'])
            );
            $vehicle->setLastServiceDate(
                new \DateTime($data['lastServiceDate'])
            );
            $vehicle->setStatus($data['status']);
            $vehicle->setCustomer($customer);

            $manager->persist($vehicle);
        }

        $manager->flush();*/
    }
}
