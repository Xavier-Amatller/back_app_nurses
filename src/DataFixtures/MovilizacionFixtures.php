<?php

namespace App\DataFixtures;

use App\Entity\Movilizacion;
use App\Entity\Registro;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;


class MovilizacionFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $registros = $manager->getRepository(Registro::class)->findAll();

        foreach ($registros as $registro) {

            if ($registro->getMovilizacion() !== null) {
                continue;
            }

            $movilizacion = new Movilizacion();

            $movilizacion->setMovSedestacion($faker->boolean());
            $movilizacion->setMovAjudaDeambulacion($faker->boolean());

            $movilizacion->setMovAjudaDescripcion($faker->optional()->sentence(3));
            $movilizacion->setMovCambios($faker->optional()->sentence(2));
            $movilizacion->setMovDecubitos($faker->optional()->word());

            $movilizacion->setRegistro($registro);

            $manager->persist($movilizacion);
            $manager->persist($registro);
        }

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            PacienteFixtures::class,
            RegistroFixtures::class
        ];
    }
}