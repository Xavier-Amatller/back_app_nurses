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
            'Blanda',
            'Baja en sal',
            'Para diabéticos',
            'Triturada',
            'Líquida',
            'Hipocalórica',
            'Hiperproteica',
            'Sin gluten',
            'Baja en grasas',
        ];
        foreach ($texturas as $desc) {
            $tipoTextura = new TiposTexturas();
            $tipoTextura->setTTextDesc($desc);
            $manager->persist($tipoTextura);
        }
        $manager->flush();
    }
}
