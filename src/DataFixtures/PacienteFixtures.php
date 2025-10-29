<?php

namespace App\DataFixtures;

use App\Entity\Paciente;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class PacienteFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES'); // Faker en català

        for ($i = 1; $i <= 30; $i++) {
            $paciente = new Paciente();

            // History Number of the patient
            $paciente->setPacNumhistorial(1000 + $i);

            $paciente->setPacNombre($faker->firstName());
            $paciente->setPacApellidos($faker->lastName() . ' ' . $faker->lastName());

            // date of birth (entre 1940 y 2020)
            $fechaNacimiento = $faker->dateTimeBetween('-85 years', '-18 years');
            $paciente->setPacFechaNacimiento($fechaNacimiento);

            // Adress
            $paciente->setPacDireccionCompleta($faker->address());

            // Langauge
            $lenguas = ['Castellà', 'Catalá','Anglès', 'Francés'];
            $paciente->setPacLenguaMaterna($faker->randomElement($lenguas));

            // Antecedentes y alergias
            //Preguntar si quieren un listado de antecedentes también
            $paciente->setPacAntecedentes($faker->paragraphs(2, true));
            $paciente->setPacAlergias($faker->sentence(100));

            // caregiver
            $paciente->setPacNombreCuidador($faker->name());
            $paciente->setPacTelefonoCuidador($faker->numerify('6########'));

            // date of entry
            $fechaIngreso = $faker->dateTimeBetween('-1 years', 'now');
            $paciente->setPacFechaIngreso($fechaIngreso);

            // Timestamp actual
            $paciente->setPacTimestamp(new \DateTime());

            $manager->persist($paciente);
        }

        $manager->flush();
    }
}