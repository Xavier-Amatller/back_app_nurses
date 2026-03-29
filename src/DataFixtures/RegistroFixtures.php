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


                $fecha = (new \DateTimeImmutable('today'))->modify("-$i days");
               
                // Create 3 records per day at different times: 00:00, 10:00, 14:00
                $times = ['00:00', '10:00', '14:00'];
               
                foreach ($times as $time) {
                    $registro = new Registro();
                    $registro->setPaciente($paciente);
                    $registro->setAuxiliar($faker->randomElement($auxiliares));
                   
                    $fechaConHora = $fecha->setTime(...explode(':', $time));
                    $registro->setRegTimestamp($fechaConHora);
                   
                    $manager->persist($registro);
                }
            }
        }
        $manager->flush();
       
    }
    public function getDependencies(): array
    {
        return [
            PacienteFixtures::class,
            AuxFixtures::class,
        ];
    }
}