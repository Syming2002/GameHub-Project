<?php

namespace App\Tests\Controller;

use App\Entity\BoardGame;
use App\Entity\Category;
use App\Entity\User;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BoardGameCrudControllerTest extends WebTestCase {

    private function creerAdmin(EntityManagerInterface $em): User {
        $admin = new User();
        $admin->setUserLastName("Admin");
        $admin->setUserFirstName("Admin");
        $admin->setUserEmail("admin-" . uniqid() . "@example.com");
        $admin->setUserPassword("azerty123");
        $admin->setUserType(["ROLE_ADMIN"]);

        $em->persist($admin);
        $em->flush();

        return $admin;
    }

    private function createTestData(EntityManagerInterface $em): array {
        $categorie = new Category();
        $categorie->setCategoryName("Category Test");

        $em->persist($categorie);

        $em->flush();

        return [$categorie];
    }
    
    #[Test]
    public function createBoardGameTest() {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        [$categorie] = $this->createTestData($em);
        
        $boardGame = new BoardGame();
        $boardGame->setTitle("Test Board Game");
        $boardGame->setCategory($categorie);
        $boardGame->setAverageDuration(new DateTime("00:30:00"));
        $boardGame->setCopyNumber(8);
        $boardGame->setDescription("Test Board Game Description");
        $boardGame->setMaxPlayer(4);
        $boardGame->setMinAge(6);

        $em->persist($boardGame);
        $em->flush();

        $id = $boardGame->getId();
        self::assertNotNull($id);

        $em->clear();

        $boardGameInDb = $em->getRepository(BoardGame::class)
                ->find($id);
        self::assertNotNull($boardGameInDb);

        self::assertSame(
            'Test Board Game',
            $boardGameInDb->getTitre()
        );
    }

    #[Test]
    public function modifyBoardGame() {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        [$categorie] = $this->createTestData($em);

        $newBoardGame = new BoardGame();

        
        $newBoardGame->setTitle("Test Board Game");
        $newBoardGame->setCategory($categorie);
        $newBoardGame->setAverageDuration(new DateTime("00:30:00"));
        $newBoardGame->setCopyNumber(8);
        $newBoardGame->setDescription("Test Board Game Description");
        $newBoardGame->setMaxPlayer(4);
        $newBoardGame->setMinAge(6);

        $em->persist($newBoardGame);
        $em->flush();

        $id = $newBoardGame->getId();
        
        $newBoardGame->setTitle("Test Board Game 2");

        $em->flush();

        $em->clear();

        $boardGameModify = $em->getRepository(BoardGame::class)
                ->find($id);

        self::assertSame(
            'Test Board Game 2',
            $boardGameModify->getTitre()
        );
    }


    #[Test]
    public function deleteBoardGame() {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->creerAdmin($em);
        $client->loginUser($admin);

        [$categorie] = $this->createTestData($em);

        $newBoardGame = new BoardGame();

        $newBoardGame->setTitle("Test Board Game");
        $newBoardGame->setCategory($categorie);
        $newBoardGame->setAverageDuration(new DateTime("00:30:00"));
        $newBoardGame->setCopyNumber(8);
        $newBoardGame->setDescription("Test Board Game Description");
        $newBoardGame->setMaxPlayer(4);
        $newBoardGame->setMinAge(6);

        $em->persist($newBoardGame);
        $em->flush();

        $id = $newBoardGame->getId();
        
        $em->remove($newBoardGame);

        $em->flush();

        $em->clear();

        $boardGameDeleted = $em->getRepository(BoardGame::class)
                ->find($id);

        self::assertNull($boardGameDeleted);
    }
}