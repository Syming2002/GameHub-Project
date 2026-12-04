<?php

namespace App\Tests\Controller;

use App\Entity\BoardGame;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BoardGameCrudController extends WebTestCase {
    private function createAdmin(EntityManagerInterface $em): User {
        $admin = new User();

        $admin->setUserLastName("Admin");
        $admin->setUserFirstName("Admin");

        $admin->setUserEmail("admin-" . uniqid() . "@example.com");

        $admin->setUserPassword("azerty123!");

        $em->persist($admin);
        $em->flush();

        return $admin;
    }

    private function createTestData(EntityManagerInterface $em): array {
        $category = new Category();
        $category->setCategoryName("Roleplay");

        $em->persist($category);

        $em->flush();

        return [$category];
    }

    public function createTestBoardGame() {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin($em);

        $client->loginUser($admin);

        [$category] = $this->createTestData($em);

        $boardGame = new BoardGame();

        $boardGame->setTitle("Test");
    }
}