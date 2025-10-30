<?php

namespace App\DataFixtures;

use App\Entity\Habitacion;
use App\Entity\Paciente;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class HabitacionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        // Obtain the data of the patients
        $pacientes = $manager->getRepository(Paciente::class)->findAll();
        $numHabitaciones = 20;
        $pacientesDisponibles = $pacientes;
        for ($i = 1; $i <= $numHabitaciones; $i++) {
            $habitacion = new Habitacion();
            $habitacion->setHabId('H' . str_pad((string)$i, 3, '0', STR_PAD_LEFT));
            // Observations of the rooms without patients
            $observacionesLibres = [
                "Habitació en manteniment.",
                "Habitació lliure sense assignar.",
                "Habitació amb llit ajustable i equipament mèdic.",
                "Habitació amb bany privat.",
                "Habitació preparada per a nou ingrés."
            ];
           // Observations of the rooms with assigned patients
            $observacionesPaciente = [
                "Pacient estable i sota observació mèdica.",
                "Pacient amb control diari de constants vitals.",
                "Pacient en procés de rehabilitació.",
                "Pacient amb dieta específica recomanada.",
                "Pacient necessita supervisió contínua."
            ];
            // assign a room to the patient
            if (!empty($pacientesDisponibles) && $faker->boolean(70)) { 
                $paciente = array_pop($pacientesDisponibles);
                $habitacion->setPaciente($paciente);
                $habitacion->setHabObs($faker->randomElement($observacionesPaciente));
            } else {
                // free room 
                $habitacion->setHabObs($faker->randomElement($observacionesLibres));
            }

            $manager->persist($habitacion);
        }

        $manager->flush();
    }
}