<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $articles = [
            ["id"=>"1", "title"=>"Oppo Reno4 F", "content"=>"Durable toy designed for heavy chewers.", "created_at"=>"2025-02-24 23:33:05", "updated_at"=>"2021-03-26 10:52:23", "author_id"=>"1"],
            ["id"=>"2", "title"=>"Gionee S8", "content"=>"A creamy blend of avocados and lime juice, great for spreads or dips.", "created_at"=>"2021-09-12 03:15:03", "updated_at"=>"2020-09-12 00:46:59", "author_id"=>"2"],
            ["id"=>"3", "title"=>"HTC Hero S", "content"=>"Unsweetened coconut flakes for baking and topping.", "created_at"=>"2022-10-17 11:15:27", "updated_at"=>"2024-11-13 15:05:44", "author_id"=>"3"]
        ];

        $users = [
            ["id"=>"1", "email"=>"lswatridge0@sina.com.cn", "roles"=>["ROLE_USER", "ROLE_ADMIN", "ROLE_EDITOR"], "password"=>"eE5'9!(8iI", "username"=>"kgrundell0"],
            ["id"=>"2", "email"=>"lromushkin1@blog.com", "roles"=>['ROLE_USER','ROLE_EDITOR'], "password"=>"rO8!3&quot;bi&quot;@3W&quot;", "username"=>"jotton1"],
            ["id"=>"3", "email"=>"scollingdon2@freewebs.com", "roles"=>['ROLE_EDITOR', 'ROLE_ADMIN', 'ROLE_USER'], "password"=>"cD7)m.L(|LpUhX?", "username"=>"apiddington2"],
        ];

        $usersInDb = [];
        foreach ($users as $data) {
            $user = new User();
            $user->setEmail($data["email"]);
            $user->setRoles($data["roles"]);
            $user->setPassword($data["password"]);
            $user->setUsername($data["username"]);

            $manager->persist($user);
            $usersInDb[] = $user;
        }

        $categories = [
            ["id"=>"1", "name"=>"Home"],
            ["id"=>"2", "name"=>"Art Supplies"],
            ["id"=>"3", "name"=>"Food - Cereals"],
        ];

        $article_category = [
            ["article_id"=>"1", "category_id"=>"1"],
            ["article_id"=>"2", "category_id"=>"2"],
            ["article_id"=>"3", "category_id"=>"3"],
        ];

        $categoriesInDb = [];
        foreach ($categories as $data) {
            $category = new Category();
            $category->setName($data["name"]);


            $manager->persist($category);
            $categoriesInDb[] = $category;
        }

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

