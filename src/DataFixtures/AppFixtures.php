<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin1234'));
        $manager->persist($admin);

        $alice = new User();
        $alice->setUsername('alice');
        $alice->setEmail('alice@example.com');
        $alice->setRoles(['ROLE_USER']);
        $alice->setPassword($this->passwordHasher->hashPassword($alice, 'alice1234'));
        $manager->persist($alice);

        $bob = new User();
        $bob->setUsername('bob');
        $bob->setEmail('bob@example.com');
        $bob->setRoles(['ROLE_USER']);
        $bob->setPassword($this->passwordHasher->hashPassword($bob, 'bob12345'));
        $manager->persist($bob);

        $cuisine = new Category();
        $cuisine->setName('Cuisine');
        $manager->persist($cuisine);

        $voyage = new Category();
        $voyage->setName('Voyage');
        $manager->persist($voyage);

        $sport = new Category();
        $sport->setName('Sport');
        $manager->persist($sport);

        $article1 = new Article();
        $article1->setTitle('Ma recette de crêpes');
        $article1->setContent('De la farine, des œufs, du lait et un peu de patience.');
        $article1->setCreatedAt(new \DateTimeImmutable('-2 days'));
        $article1->setAuthor($alice);
        $article1->addCategory($cuisine);
        $manager->persist($article1);

        $article2 = new Article();
        $article2->setTitle('Manger à Rome');
        $article2->setContent('Mes meilleures adresses pour manger des pâtes à Rome.');
        $article2->setCreatedAt(new \DateTimeImmutable('-1 day'));
        $article2->setAuthor($bob);
        $article2->addCategory($cuisine);
        $article2->addCategory($voyage);
        $manager->persist($article2);

        $manager->flush();
    }
}