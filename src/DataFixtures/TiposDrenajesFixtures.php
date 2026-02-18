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
            'Drenatge toràcic',
            'Drenatge pleural',
            'Drenatge peritoneal',
            'Drenatge de Jackson-Pratt',
            'Drenatge de Penrose',
            'Drenatge ventricular',
            'Drenatge de Redon',
            'Drenatge de Kehr',
            'Drenatge de Foley'
        ];


        foreach ($tipos as $desc) {
            $tipo = new TiposDrenajes();
            $tipo->setTDreDesc($desc);
            $manager->persist($tipo);
        }

        $manager->flush();
    }
}
