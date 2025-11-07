<?php

namespace App\DataFixtures;

use App\Entity\Annonce;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $annonces = [
            ['a123', 'Livraison A', 43.6, 1.43, 15, 'Ariana'],
            ['a456', 'Plombier B', 37.3, 9.87, 5, 'Bizerte'],
            ['a789', 'Jardinier C', 36.8, 10.18, 8, 'Tunis'],
        ];

        foreach ($annonces as [$id, $title, $lat, $lon, $radius, $city]) {
            $annonce = new Annonce();
            $annonce->setTitle($title);
            $annonce->setLatitude($lat);
            $annonce->setLongitude($lon);
            $annonce->setCoverageRadiusKm($radius);
            $annonce->setCity($city); 
            $manager->persist($annonce);
        }
        

        $manager->flush();
    }
}
