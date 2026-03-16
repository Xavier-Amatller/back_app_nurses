<?php


namespace App\DataFixtures;


use App\Entity\ConstantesVitales;
use App\Entity\Registro;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;




class ConstantesVitalesFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');


        $registros = $manager->getRepository(Registro::class)->findAll();


        foreach ($registros as $registro) {
            if ($registro->getConstantesVitales() !== null) {
                continue;
            }


            $cv = new ConstantesVitales();


            $cv->setCvTaSistolica($faker->numberBetween(90, 140));
            $cv->setCvTaDiastolica($faker->numberBetween(60, 90));
            $cv->setCvFrequenciaRespiratoria($faker->numberBetween(12, 25));
            $cv->setCvPulso($faker->numberBetween(60, 100));
            $cv->setCvTemperatura($faker->numberBetween(36, 38));
            $cv->setCvSaturacionOxigeno($faker->numberBetween(90, 100));
            $cv->setCvTalla($faker->optional()->numberBetween(150, 200));
            $cv->setCvDiuresis($faker->optional()->numberBetween(400, 2000));
            $cv->setCvDeposiciones($faker->optional()->word());
            $cv->setCvStp($faker->optional()->numberBetween(0, 1000));
            $cv->setCvTimestamp($registro->getRegTimestamp());
            $cv->setRegistro($registro);
            $registro->setConstantesVitales($cv);


            $manager->persist($cv);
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