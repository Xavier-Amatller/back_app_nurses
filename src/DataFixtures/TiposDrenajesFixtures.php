<?php

namespace App\DataFixtures;

use App\Entity\TiposDrenajes;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TiposDrenajesFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $tipos = [
            'Drenaje torácico',
            'Drenaje pleural',
            'Drenaje peritoneal',
            'Drenaje de Jackson-Pratt',
            'Drenaje de Penrose',
            'Drenaje ventricular',
            'Drenaje de Redon',
            'Drenaje de Kehr',
            'Drenaje de Foley'
        ];

        foreach ($tipos as $desc) {
            $tipo = new TiposDrenajes();
            $tipo->setTDreDesc($desc);
            $manager->persist($tipo);
        }

        $manager->flush();
    }
}