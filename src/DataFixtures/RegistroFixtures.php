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

        // Obtain data about the patients and auxiliaries
        $auxiliares = $manager->getRepository(Auxiliar::class)->findAll();
        $pacientes = $manager->getRepository(Paciente::class)->findAll();

        if (empty($auxiliares) || empty($pacientes)) {
            echo "No hay auxiliares o pacientes cargados. Ejecuta primero sus fixtures.\n";
            return;
        }

        // Create more registration
        for ($i = 1; $i <= 30; $i++) {
            $registro = new Registro();

            //  The relations
            $registro->setAuxiliar($faker->randomElement($auxiliares));
            $registro->setPaciente($faker->randomElement($pacientes));
            $registro->setRegTimestamp($faker->dateTimeBetween('-6 months', 'now'));

            // Create a diagnostic for the register
            $diagnostico = new Diagnostico();
            $diagnostico->setDiaMotivo($faker->sentence(6));
            $diagnostico->setDiaDiagnostico($faker->sentence(10));

            $registro->setDiagnostico($diagnostico);
            $diagnostico->setRegistro($registro);

            $manager->persist($diagnostico);
            $manager->persist($registro);
        }

        $manager->flush();
    }

    // This ensures that dependencies (Patients and Assistants) are loaded first.
    public function getDependencies(): array
    {
        return [
            AuxFixtures::class,
            PacienteFixtures::class,
        ];
    }
}