<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use FakerRestaurant\Provider\fr_FR\Restaurant;

class ArticleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {

        $faker = Factory::create('fr_FR');
        $faker->addProvider(new Restaurant($faker));

        $categories = ["Food - Vegetables", "Fitness", "Books","Food - Sides"];


        foreach($categories as $cat) {
            $category = (new Category())
                            ->setName($cat);

            $manager->persist($category);

            // $cats[] = $category;
            // ou
            $this->addReference($cat, $category);
        }

        for ($i=1; $i <= 10 ; $i++) {
            $article = (new Article())
                        ->setTitle($faker->sentence(2))
                        ->setContent($faker->paragraphs(10, true))
                        ->addCategory($this->getReference($faker->randomElement($categories), Category::class))
                        ->setAuthor($this->getReference('USER' . $faker->numberBetween(1, 10), User::class))
                        ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTime()))
                        ->setUpdatedAt(\DateTimeImmutable::createFromMutable($faker->dateTime()));

            $manager->persist($article);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
