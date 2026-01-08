<?php

namespace App\DataFixtures;

use App\Entity\Registro;
use App\Entity\Diagnostico;
use App\Entity\Paciente;
use App\Entity\Auxiliar;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class RegistroFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $auxiliares = $manager->getRepository(Auxiliar::class)->findAll();
        $pacientes = $manager->getRepository(Paciente::class)->findAll();

        foreach ($pacientes as $paciente) {

            for ($i = 6; $i >= 0; $i--) {

                $registro = new Registro();
                $registro->setPaciente($paciente);
                $registro->setAuxiliar($faker->randomElement($auxiliares));

                $fecha = (new \DateTimeImmutable('today'))->modify("-$i days");
                $registro->setRegTimestamp($fecha);

                $manager->persist($registro);
            }
        }
        $manager->flush();
        
    }

    // This ensures that dependencies (Patients and Assistants) are loaded first.
    public function getDependencies(): array
    {
        return [
            PacienteFixtures::class,
            AuxFixtures::class,
        ];
    }
}