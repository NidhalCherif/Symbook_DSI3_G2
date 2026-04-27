<?php

namespace App\DataFixtures;

use App\Entity\Categories;
use App\Entity\Livres;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class LivresFixtures extends Fixture
{
    public function load(ObjectManager $em): void
    { $faker =Factory::create('fr_FR');
        $categories=['informatique','mathematique','sciences'];
        for($j=0; $j<3; $j++){
            $cat=new Categories();
            $cat->setLibelle($categories[$j])
                ->setSlug(strtolower(str_replace('','-',
                    $cat->getLibelle())))
            ->setDescription($faker->paragraph(5));
            $em->persist($cat);
               for ($i = 1; $i <= 100; $i++) {
                   $livre = new Livres();
                   $livre->setTitre($faker->name)
                       ->setSlug(strtolower(str_replace('','-',$livre->getTitre())))
                       ->setResume($faker->paragraph(10))
                       ->setEditeur($faker->company())
                       ->setDateEdition($faker->dateTimeBetween('-5 years', 'now'))
                       ->setPrix($faker->randomFloat(3,10,200))
                       ->setQte(random_int(1, 200))
                       ->setImage('https://picsum.photos/400/?id='.$i)
                       ->setIsbn($faker->isbn13())
                   ->setCat($cat);
                    $em->persist($livre);
       }}

        $em->flush();
    }
}
