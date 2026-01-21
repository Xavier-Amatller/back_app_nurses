<?php

namespace App\DataFixtures;

use App\Entity\Diagnostico;
use App\Entity\Registro;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class DiagnosticoFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        // Obtener todos los registros
        $registros = $manager->getRepository(Registro::class)->findAll();

        foreach ($registros as $registro) {

            // Saltar si ya tiene diagnóstico (por seguridad)
            if ($registro->getDiagnostico() !== null) {
                continue;
            }

            // Crear nuevo diagnóstico
            $diagnostico = new Diagnostico();
            $diagnostico->setDiaMotivo($faker->sentence(6));
            $diagnostico->setDiaDiagnostico($faker->sentence(10));

            // Vincular registro y diagnóstico
            $registro->setDiagnostico($diagnostico);
            $diagnostico->setRegistro($registro); // opcional pero seguro

            // Persistir ambos
            $manager->persist($diagnostico);
            $manager->persist($registro);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PacienteFixtures::class,
            RegistroFixtures::class,
        ];
    }
}