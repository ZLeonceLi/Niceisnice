<?php

namespace App\DataFixtures;

use App\Entity\Carnet;
use App\Entity\Catalogue;
use App\Entity\Lieu;
use App\Entity\Member;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    // Constants for references (catalogues)
    private const CATALOGUE_LEONCE = 'catalogue-leonce';
    private const CATALOGUE_LAURA = 'catalogue-laura';
    private const CATALOGUE_ELISA = 'catalogue-elisa';

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        // Étape 1 : Créer les catalogues en chargeant les membres par email
        foreach ($this->cataloguesGenerator() as [$nom, $catalogueRef, $memberEmail]) {
            $catalogue = new Catalogue();
            $catalogue->setNom($nom);

            // Charger le membre par son email depuis la base de données
            if ($memberEmail) {
                $member = $manager->getRepository(Member::class)->findOneBy(['email' => $memberEmail]);
                if ($member) {
                    $member->setCatalogue($catalogue);
                }
            }

            $manager->persist($catalogue);
            $manager->flush();

            $this->addReference($catalogueRef, $catalogue);
        }

        $lieux = [];
        foreach ($this->lieuxGenerator() as [$nom, $type, $catalogueRef]) {
            $lieu = new Lieu();
            $lieu->setNom($nom);
            $lieu->setType($type);

            $catalogue = $this->getReference($catalogueRef, Catalogue::class);
            $lieu->setCatalogue($catalogue);

            $manager->persist($lieu);
            $lieux[] = $lieu; 
        }
        $manager->flush();

        // Étape 3 : Créer les carnets en chargeant les membres par email
        foreach ($this->carnetsGenerator() as [$titre, $description, $isPublic, $memberEmail, $lieuxIndices]) {
            $carnet = new Carnet();
            $carnet->setTitre($titre);
            $carnet->setDescription($description);
            $carnet->setIsPublic($isPublic);

            // Charger le membre auteur par son email depuis la base de données
            if ($memberEmail) {
                $member = $manager->getRepository(Member::class)->findOneBy(['email' => $memberEmail]);
                if ($member) {
                    $carnet->setAuteur($member);
                }
            }

            foreach ($lieuxIndices as $index) {
                if (isset($lieux[$index])) {
                    $carnet->addLieux($lieux[$index]);
                }
            }

            $manager->persist($carnet);
        }

        

        $manager->flush();
    }

    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    /**
     * Generates initialization data for catalogues :
     * [nom, catalogue reference, member email]
     * @return \Generator
     */
    private function cataloguesGenerator()
    {
        yield ['Catalogue de Leonce', self::CATALOGUE_LEONCE, 'leonce@localhost'];
        yield ['Catalogue de Laura', self::CATALOGUE_LAURA, 'laura@localhost'];
        yield ['Catalogue de Elisa', self::CATALOGUE_ELISA, 'elisa@localhost'];
    }

    /**
     * Generates initialization data for lieux :
     * [nom, type, catalogue reference]
     * @return \Generator
     */
    private function lieuxGenerator()
    {
        // Lieux pour le catalogue de Leonce
        yield ['Promenade Des Anglais', 'Plage', self::CATALOGUE_LEONCE];
        yield ['Colline du Château', 'Parc', self::CATALOGUE_LEONCE];
        yield ['Place Masséna', 'Place', self::CATALOGUE_LEONCE];
        yield ['MAMAC', 'Musée', self::CATALOGUE_LEONCE];
        yield ['Babbo Mio', 'Restaurant', self::CATALOGUE_LEONCE];

        // Lieux pour le catalogue de Laura
        yield ['Cours Saleya', 'Marché', self::CATALOGUE_LAURA];
        yield ['Coulée Verte', 'Parc', self::CATALOGUE_LAURA];
        yield ['Parc Phoenix', 'Parc', self::CATALOGUE_LAURA];
        yield ['Baie des Anges', 'Plage', self::CATALOGUE_LAURA];
        yield ['Trafalbar', 'Bar', self::CATALOGUE_LAURA];

        // Lieux pour le catalogue de Elisa
        yield ['Place Garibaldi', 'Place', self::CATALOGUE_ELISA];
        yield ['Waka Bar', 'Bar', self::CATALOGUE_ELISA];
        yield ['Opéra de Nice', 'Monument', self::CATALOGUE_ELISA];
        yield ['Le Vieux Port', 'Monument', self::CATALOGUE_ELISA];
        yield ['Musée Matisse', 'Musée', self::CATALOGUE_ELISA];
        yield ['Musée Marc Chagall', 'Musée', self::CATALOGUE_ELISA];
        yield ['Mama Mia', 'Restaurant', self::CATALOGUE_ELISA];
        yield ['Le Wayn\'s', 'Bar', self::CATALOGUE_ELISA];
        yield ['Plage Mala', 'Plage', self::CATALOGUE_ELISA];
        yield ['Avenue Jean Médecin', 'Rue', self::CATALOGUE_ELISA];
    }

    /**
     * Generates initialization data for carnets :
     * [titre, description, isPublic, member email, array of lieu indices]
     * @return \Generator
     */
    private function carnetsGenerator()
    {
        // Carnets de Leonce (indices 0-4)
        yield [
            'Mes Plages Préférées',
            'Collection des plus belles plages de Nice',
            true,
            'leonce@localhost',
            [0] // Promenade Des Anglais
        ];

        yield [
            'Endroits Culturels',
            'Mes lieux culturels favoris à Nice',
            true,
            'leonce@localhost',
            [1, 3] // Colline du Château, MAMAC
        ];

        yield [
            'Carnet Privé',
            'Mes découvertes secrètes',
            false,
            'leonce@localhost',
            [2, 4] // Place Masséna, Babbo Mio
        ];

        // Carnets de Laura (indices 5-9)
        yield [
            'Parcs et Nature',
            'Les meilleurs endroits pour se détendre',
            true,
            'laura@localhost',
            [6, 7] // Coulée Verte, Parc Phoenix
        ];

        yield [
            'Sorties Entre Amis',
            'Bars et lieux de sortie',
            true,
            'laura@localhost',
            [9] // Trafalbar
        ];

        yield [
            'Mes Favoris Privés',
            'Liste personnelle',
            false,
            'laura@localhost',
            [5, 8] // Cours Saleya, Baie des Anges
        ];

        // Carnets de Elisa (indices 10-19)
        yield [
            'Musées de Nice',
            'Tour complet des musées',
            true,
            'elisa@localhost',
            [14, 15] // Musée Matisse, Musée Marc Chagall
        ];

        yield [
            'Architecture et Monuments',
            'Les plus beaux monuments',
            true,
            'elisa@localhost',
            [12, 13] // Opéra de Nice, Le Vieux Port
        ];

        yield [
            'Bars et Restaurants',
            'Mes adresses préférées',
            true,
            'elisa@localhost',
            [11, 16, 17] // Waka Bar, Mama Mia, Le Wayn's
        ];

        yield [
            'Week-end à Nice',
            'Programme complet pour un week-end',
            false,
            'elisa@localhost',
            [10, 14, 18, 19] // Place Garibaldi, Musée Matisse, Plage Mala, Avenue Jean Médecin
        ];
    }
}