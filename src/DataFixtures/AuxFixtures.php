<?php

namespace App\DataFixtures;

use App\Entity\Auxiliar;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class AuxFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        for ($i = 1; $i <= 20; $i++) {
            $auxiliar = new Auxiliar();

            $numTreballador = 'AUX' . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
            $auxiliar->setAuxNumTrabajador($numTreballador);

            $auxiliar->setAuxNombre($faker->firstName());
            $auxiliar->setAuxApellidos($faker->lastName() . ' ' . $faker->lastName());

            if ($i === 1) {
                $auxiliar->setRoles(['ROLE_ADMIN']);
            } else {
                $auxiliar->setRoles(['ROLE_AUXILIAR']);
            }

            $plainPassword = 'contrasenya' . $i;
            $auxiliar->setAuxPassword($plainPassword);

            $manager->persist($auxiliar);
        }

        $manager->flush();
    }
}