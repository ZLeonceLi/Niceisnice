<?php

namespace App\DataFixtures;

use App\Entity\Member;
use App\Entity\Catalogue;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MemberFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Créer les membres de test
        foreach ($this->membersDataGenerator() as [$name, $email, $plainPassword, $roles]) {
            $member = new Member();
            $password = $this->hasher->hashPassword($member, $plainPassword);
            $member->setEmail($email);
            $member->setPassword($password);
            $member->setName($name);
            $member->setRoles($roles);

            $manager->persist($member);
            $manager->flush(); // Flush pour avoir un ID

            // Sauvegarder la référence par email pour AppFixtures
            $this->addReference('member_' . $email, $member);
        }
    }

    private function membersDataGenerator()
    {
        // Format: [name, email, password, roles]
        yield ['Leonce', 'leonce@localhost', '123456', ['ROLE_ADMIN']];
        yield ['Laura', 'laura@localhost', '123456', ['ROLE_USER']];
        yield ['Elisa', 'elisa@localhost', '123456', ['ROLE_USER']];
    }
}
