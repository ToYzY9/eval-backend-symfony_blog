<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{

    public const ADMIN = 'ADMIN_USER';

    public function __construct(
        private readonly UserPasswordHasherInterface $hacher
    ){}
    public function load(ObjectManager $manager): void
    {

        $user = new User();
        $user->setRoles(['ROLE_ADMIN'])
            ->setEmail('admin@test.fr')
            ->setUsername('admin')
            ->setPassword($this->hacher->hashPassword($user, 'admin'));

        $this->addReference(self::ADMIN, $user);

        $manager->persist($user);

        for ($i=1; $i <= 10; $i++) {
            $user = new User();
            $user->setRoles([])
                ->setEmail("user". $i ."@test.fr")
                ->setUsername("user".$i)
                ->setPassword($this->hacher->hashPassword($user, '0000'));

            $manager->persist($user);

            // $users[] = $user;
            // ou
            $this->addReference('USER' . $i, $user);

        }

        $manager->flush();
    }
}

