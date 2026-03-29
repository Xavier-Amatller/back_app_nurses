<?php

namespace App\DataFixtures;

use App\Entity\Dieta;
use App\Entity\Registro;
use App\Entity\TiposDieta;
use App\Entity\TiposTexturas;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class DietaFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $registros = $manager->getRepository(Registro::class)->findAll();
        $texturas = $manager->getRepository(TiposTexturas::class)->findAll();
        $tiposDietas = $manager->getRepository(TiposDieta::class)->findAll();

        if (empty($registros) || empty($texturas) || empty($tiposDietas)) {
            echo "Faltan registros, texturas o tipos de dietas.\n";
            return;
        }

        foreach ($registros as $registro) {

            if ($registro->getDieta() !== null) {
                continue;
            }

            if ($faker->boolean(50)) {

                $dieta = new Dieta();


                $dieta->setRegistro($registro);

                $dieta->setDieTText($faker->randomElement($texturas));

                $tipos = $faker->randomElements($tiposDietas, rand(1, 3));
                foreach ($tipos as $tipo) {
                    $dieta->addTiposDieta($tipo);
                }

                $dieta->setDieAutonomo($faker->boolean());
                $dieta->setDieProtesi($faker->boolean());

                $manager->persist($dieta);
                $manager->persist($registro);
            }
        }

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            TiposDietaFixtures::class,
            TiposTexturasFixtures::class,
            RegistroFixtures::class
        ];
    }
}