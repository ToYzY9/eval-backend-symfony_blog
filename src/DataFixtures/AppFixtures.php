<?php

namespace App\DataFixtures;

use App\Entity\Article;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $articles = [
            ["id"=>"1", "title"=>"Oppo Reno4 F", "content"=>"Durable toy designed for heavy chewers.", "created_at"=>"2025-02-24 23:33:05", "updated_at"=>"2021-03-26 10:52:23"],
            ["id"=>"2", "title"=>"Gionee S8", "content"=>"A creamy blend of avocados and lime juice, great for spreads or dips.", "created_at"=>"2021-09-12 03:15:03", "updated_at"=>"2020-09-12 00:46:59"],
            ["id"=>"3", "title"=>"HTC Hero S", "content"=>"Unsweetened coconut flakes for baking and topping.", "created_at"=>"2022-10-17 11:15:27", "updated_at"=>"2024-11-13 15:05:44"]
        ];

        foreach ($articles as $data) {
            $article = new Article();
            $article->setTitle($data["title"]);
            $article->setContent($data["content"]);
            $article->setCreatedAt(new \DateTimeImmutable($data["created_at"]));
            $article->setUpdatedAt(new \DateTimeImmutable($data["updated_at"]));

            $manager->persist($article);
        }


        $manager->flush();
    }
}

