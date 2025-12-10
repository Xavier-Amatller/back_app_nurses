<?php

namespace App\DataFixtures;

use App\Entity\TiposDieta;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TiposDietaFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $hospitalDiets = [
            'Dieta líquida completa',
            'Dieta blanda',
            'Dieta hiposódica',
            'Dieta diabética',
            'Dieta hipocalórica',
            'Dieta alta en proteínas',
            'Dieta sin gluten',
            'Dieta normocalórica',
            'Dieta para insuficiencia renal',
            'Dieta cardiaca'
        ];

        foreach ($hospitalDiets as $desc) {
            $tipoDieta = new TiposDieta();
            $tipoDieta->setTDieDesc($desc);
            $manager->persist($tipoDieta);
        }

        $manager->flush();
    }
}