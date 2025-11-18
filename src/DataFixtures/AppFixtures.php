<?php

namespace App\DataFixtures;

use App\Entity\Catalogue;
use App\Entity\Lieu;
use App\Entity\Member;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Données pour générer des lieux variés avec leurs types associés
        $lieuxData = [
            ['nom' => 'Promenade Des Anglais', 'type' => 'Plage'],
            ['nom' => 'Colline du Château', 'type' => 'Parc'],
            ['nom' => 'Place Masséna', 'type' => 'Place'],
            ['nom' => 'Place Garibaldi', 'type' => 'Place'],
            ['nom' => 'Cours Saleya', 'type' => 'Place'],
            ['nom' => 'MAMAC', 'type' => 'Musée'],
            ['nom' => 'Coulée Verte', 'type' => 'Parc'],
            ['nom' => 'Parc Phoenix', 'type' => 'Parc'],
            ['nom' => 'Babbo Mio', 'type' => 'Restaurant'],
            ['nom' => 'Baie des Anges', 'type' => 'Plage'],
            ['nom' => 'Plage Mala', 'type' => 'Plage'],
            ['nom' => 'Trafalbar', 'type' => 'Bar'],
            ['nom' => 'Waka Bar', 'type' => 'Bar'],
            ['nom' => 'Opéra de Nice', 'type' => 'Monument'],
            ['nom' => 'Le Vieux Port', 'type' => 'Monument'],
            ['nom' => 'Avenue Jean Médecin', 'type' => 'Place'],
            ['nom' => 'Musée Matisse', 'type' => 'Musée'],
            ['nom' => 'Musée Marc Chagall', 'type' => 'Musée'],
            ['nom' => 'Mama Mia', 'type' => 'Restaurant'],
            ['nom' => 'Le Wayn\'s', 'type' => 'Bar'],
        ];

        // Créer quelques catalogues de test
        $catalogues = [];

        $catalogue1 = new Catalogue();
        $catalogue1->setNom('Catalogue de Leonce');
        $manager->persist($catalogue1);
        $catalogues[] = $catalogue1;

        $catalogue2 = new Catalogue();
        $catalogue2->setNom('Catalogue de Laura');
        $manager->persist($catalogue2);
        $catalogues[] = $catalogue2;

        $catalogue3 = new Catalogue();
        $catalogue3->setNom('Catalogue de Elisa');
        $manager->persist($catalogue3);
        $catalogues[] = $catalogue3;

        // Pour chaque catalogue, attribuer entre 2 et 5 lieux
        $indexLieu = 0;

        foreach ($catalogues as $catalogue) {
            $nombreLieux = rand(2, 5);

            for ($i = 0; $i < $nombreLieux && $indexLieu < count($lieuxData); $i++) {
                $lieu = new Lieu();
                $lieu->setNom($lieuxData[$indexLieu]['nom']);
                $lieu->setType($lieuxData[$indexLieu]['type']);
                $lieu->setCatalogue($catalogue);

                $manager->persist($lieu);
                $indexLieu++;
            }
        }

        foreach ($this->membersGenerator() as [$name, $email, $plainPassword, $catalogueIndex]) {
            $user = new Member();
            $password = $this->hasher->hashPassword($user, $plainPassword);
            $user->setEmail($email);
            $user->setPassword($password);
            $user->setName($name);

            // Assigner un catalogue au membre
            if ($catalogueIndex !== null && isset($catalogues[$catalogueIndex])) {
                $user->setCatalogue($catalogues[$catalogueIndex]);
            }

            $manager->persist($user);
        }
        

        $manager->flush();
    }

    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    /**
     * Generates initialization data for members :
     *  [email, plain text password, catalogue index]
     * @return \\Generator
     */
    private function membersGenerator()
    {
        yield ['Leonce','leonce@localhost','123456', 0];  // Catalogue de Leonce
        yield ['Laura','laura@localhost','123456', 1];    // Catalogue de Laura
        yield ['Elisa','elisa@localhost','123456', 2];      // Catalogue de Elisa
    }

    
}