<?php

namespace App\DataFixtures;

use App\Entity\Auxiliar;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class AuxFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('ca_ES');

        $funcions = [
            'Aseig de pacients i carros de cures',      
            'Control de roba de llit',                    
            'Recollida de dades termomètriques',         
            'Trasllat de documents',                     
            'Recepció de carros de menjar',             
            'Alimentació de pacients',                    
            'Neteja d\'habitacions',                      
            'Acompanyament i trasllat de pacients',       
            'Preparació de materials de cures',         
            'Col·laboració en l\'administració de medicaments',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $auxiliar = new Auxiliar();
            $numTreballador = 'AUX' . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
            $auxiliar->setAuxNumTrabajador($numTreballador);
            $auxiliar->setAuxNombre($faker->firstName());
            $auxiliar->setAuxApellidos($faker->lastName() . ' ' . $faker->lastName());
            $rols = [
                'Auxiliar d\'infermeria',
                $faker->randomElement($funcions)
            ];
            $auxiliar->setRoles($rols);
            $plainPassword = 'contrasenya' . $i;
            $auxiliar->setAuxPassword($plainPassword);

            $manager->persist($auxiliar);
        }

        $manager->flush();
    }
}