<?php

namespace App\DataFixtures;

use App\Entity\Drenaje;
use App\Entity\Registro;
use App\Entity\TiposDrenajes;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

use Faker\Factory as FakerFactory;

class DrenajeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $registros = $manager->getRepository(Registro::class)->findAll();
        $tiposDrenajes = $manager->getRepository(TiposDrenajes::class)->findAll();

        if (empty($registros) || empty($tiposDrenajes)) {
            echo "Faltan registros o tipos de drenajes.\n";
            return;
        }

        foreach ($registros as $registro) {

            if ($registro->getDrenaje() !== null) {
                continue;
            }

            if ($faker->boolean(50)) {

                $drenaje = new Drenaje();

                $drenaje->setRegistro($registro);

                $drenaje->setTipoDrenaje($faker->randomElement($tiposDrenajes));

                $drenaje->setDreDebito($faker->optional()->sentence(2));

                $manager->persist($drenaje);
                $manager->persist($registro);
            }
        }

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            TiposDrenajesFixtures::class,
            RegistroFixtures::class
        ];
    }
}