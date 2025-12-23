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
            'Dieta tova',
            'Dieta hiposòdica',
            'Dieta diabètica',
            'Dieta hipocalòrica',
            'Dieta alta en proteïnes',
            'Dieta sense gluten',
            'Dieta normocalòrica',
            'Dieta per a insuficiència renal',
            'Dieta cardíaca'
        ];


        foreach ($hospitalDiets as $desc) {
            $tipoDieta = new TiposDieta();
            $tipoDieta->setTDieDesc($desc);
            $manager->persist($tipoDieta);
        }

        $manager->flush();
    }
}
