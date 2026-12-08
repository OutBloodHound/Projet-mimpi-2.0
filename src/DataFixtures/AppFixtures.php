<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //---User---------------------------------------

        $admin = new User();
        $admin->setNom('Admin')
            ->setPrenom('Test')
            ->setEmail('adminTest@mail.com')
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword($this->hasher->hashPassword($admin, 'admin123'))
            ->setIsVerified(true);
        $manager->persist($admin);


        $client = new User();
        $client->setNom('Client')
            ->setPrenom('Test')
            ->setEmail('clientTest@mail.com')
            ->setRoles(['ROLE_USER'])
            ->setPassword($this->hasher->hashPassword($client, 'client123'))
            ->setIsVerified(true);
        $manager->persist($client);

        //---Categories---------------------------------------

        $imagesParCategorie = [
            'Colliers' => [
                "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1611652032931-10fc009c980a?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1588444837495-c6cfeb53f32d?w=600&auto=format&fit=crop",
            ],
            'Boucles d\'oreilles' => [
                "https://images.unsplash.com/photo-1630019852942-f89202989a59?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1535632787350-4e68ef0ac584?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1608508644127-ba99d7732fee?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1600721391776-b5cd0e0048f9?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=600&auto=format&fit=crop",
            ],
            'Bagues' => [
                "https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1591209627710-d2427565a41f?w=600&auto=format&fit=crop",
                "https://images.unsplash.com/photo-1622398925373-3f91b1e275f5?w=600&auto=format&fit=crop",
            ],
            'Bracelets' => [
                "https://images.unsplash.com/photo-1692421098809-6cdfcfea289a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGJyYWNlbGV0c3xlbnwwfHwwfHx8Mg%3D%3D",
                "https://images.unsplash.com/photo-1689397136362-dce64e557fcc?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
                "https://images.unsplash.com/photo-1717605383946-96c6884c36b4?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8YnJhY2VsZXRzfGVufDB8fDB8fHww",
                "https://images.unsplash.com/photo-1619119069152-a2b331eb392a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YnJhY2VsZXRzfGVufDB8fDB8fHwy",
            ]
        ];

        $categories = [];
        foreach (['Colliers', 'Bracelets', 'Bagues', 'Boucles d\'oreilles'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNomCat($nom);
            $manager->persist($categorie);
            $categories[] = $categorie;
        }

        //---Produits---------------------------------------
        $nomsP = [
            'Collier pendentif',
            'Bracelet fin',
            'Bague cristal',
            'Pendentif coeur',
            'Bracelet perles',
            'Collier diamant',
            'Bague solitaire',
            'Bracelet jonc',
            'Collier ras du cou',
            'Chevalière croix',
            'Bracelet manchette',
            'Bague trilogy'
        ];

        $couleurs = ['Or', 'Argent'];

        for ($i = 0; $i < 100; $i++) {
            /** @var Categorie $chosenCategory */
            $chosenCategory = $faker->randomElement($categories);
            $catNom = $chosenCategory->getNomCat();
            $chosenImage = $faker->randomElement($imagesParCategorie[$catNom]);

            $produit = new Produit();
            $produit->setNom($faker->randomElement($nomsP).' '.$faker->numberBetween(1, 99))
                ->setPrix($faker->randomFloat(2, 10, 150))
                ->setCouleur($faker->randomElement($couleurs))
                ->setStock($faker->numberBetween(0, 50))
                ->setImage($chosenImage)
                ->addCategorie($chosenCategory);
            $manager->persist($produit);
        }

        $manager->flush();
    }
}
