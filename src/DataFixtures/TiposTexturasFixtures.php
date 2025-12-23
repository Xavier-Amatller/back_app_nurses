<?php

namespace App\DataFixtures;

use App\Entity\TiposTexturas;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TiposTexturasFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $texturas = [
            'Normal',
            'Tova',
            'Baixa en sal',
            'Per a diabètics',
            'Triturada',
            'Líquida',
            'Hipocalòrica',
            'Hiperproteica',
            'Sense gluten',
            'Baixa en greixos',
        ];

        foreach ($texturas as $desc) {
            $tipoTextura = new TiposTexturas();
            $tipoTextura->setTTextDesc($desc);
            $manager->persist($tipoTextura);
        }
        $manager->flush();
    }
}
