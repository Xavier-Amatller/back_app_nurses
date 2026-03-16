<?php

namespace App\DataFixtures;

use App\Entity\Habitacion;
use App\Entity\Paciente;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class HabitacionFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            PacienteFixtures::class
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $pacientes = $manager->getRepository(Paciente::class)->findAll();
        $pacientesDisponibles = $pacientes;

        $numHabitaciones = 20;

        for ($i = 1; $i <= $numHabitaciones; $i++) {

            if (empty($pacientesDisponibles)) {
                throw new \Exception("No hi ha suficients pacients per assignar les 20 habiatcions.");
            }

            $habitacion = new Habitacion();

            $habitacion->setHabId('H' . str_pad((string)$i, 3, '0', STR_PAD_LEFT));

            $paciente = array_pop($pacientesDisponibles);
            $habitacion->setPaciente($paciente);

            $habitacion->setHabObs($faker->randomElement([
                "Pacient estable i sota observació mèdica.",
                "Pacient amb control diari de constants vitals.",
                "Pacient en procés de rehabilitació.",
                "Pacient amb dieta específica recomanada.",
                "Pacient necessita supervisió contínua."
            ]));

            $manager->persist($habitacion);
        }

        $manager->flush();
    }
}