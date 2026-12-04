<?php

namespace App\Tests\Controller;

use App\Entity\BoardGame;
use App\Entity\Category;
use App\Entity\PartyGame;
use App\Entity\User;
use DateTime;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class BoardGameCrudControllerTest extends WebTestCase {
    private function createAdmin(EntityManagerInterface $em): User {
        $admin = new User();

        $admin->setUserLastName("Admin");
        $admin->setUserFirstName("Admin");

        $admin->setUserEmail("admin-" . uniqid() . "@example.com");

        $admin->setUserPassword("azerty123!");
        $admin->setUserType(["ROLE_ADMIN"]);

        $em->persist($admin);
        $em->flush();

        return $admin;
    }

    private function createTestData(EntityManagerInterface $em): array {
        $partyGame = new PartyGame();
        $partyGame->setPartyGameName("Party Test");
        $partyGame->setPartyGameDescription("Party Test Description");
        $partyGame->setPartyGameDateTime(new DateTimeImmutable());

        $em->persist($partyGame);

        $em->flush();

        return [$partyGame];
    }

    #[Test]
    public function createBoardGame(): void {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin($em);

        $client->loginUser($admin);

        [$partyGame] = $this->createTestData($em);

        $boardGame = new BoardGame();

        $boardGame->setTitle("Test");
        $boardGame->addPartyGame($partyGame);
        $boardGame->setAverageDuration(new DateTime("00:30:00"));
        $boardGame->setCopyNumber(1);
        $boardGame->setDescription("Test");
        $boardGame->setMaxPlayer(4);
        $boardGame->setMinAge(6);
        $boardGame->setNumberPlayer(0);

        $em->persist($boardGame);
        $em->flush();

        $id = $boardGame->getId();
        self::assertNotNull($id);
        
        $em->clear();

        $boardGameinDatabase = $em->getRepository(BoardGame::class)
        ->find($id);

        self::assertSame("Test", $boardGameinDatabase->getTitle());
    }

    #[Test]
    public function modifyBoardGame(): void {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin($em);

        $client->loginUser($admin);

        [$partyGame] = $this->createTestData($em);

        $boardGame = new BoardGame();

        $boardGame->setTitle("Test");
        $boardGame->addPartyGame($partyGame);
        $boardGame->setAverageDuration(new DateTime("00:30:00"));
        $boardGame->setCopyNumber(1);
        $boardGame->setDescription("Test");
        $boardGame->setMaxPlayer(4);
        $boardGame->setMinAge(6);
        $boardGame->setNumberPlayer(0);

        $em->persist($boardGame);
        $em->flush();

        $id = $boardGame->getId();

        self::assertNotNull($id);
        
        $em->clear();

        $boardGameinDatabase = $em->getRepository(BoardGame::class)
        ->find($id);

        $boardGameinDatabase->setTitle("Tarot");
        $boardGameinDatabase->setDescription("Tarot Description");
        $boardGameinDatabase->addPartyGame($partyGame);

        self::assertSame("Tarot", $boardGameinDatabase->getTitle());
        self::assertSame("Tarot Description", $boardGameinDatabase->getDescription());


        self::assertCount(1, $boardGame->getPartyGame());
    }

    // #[Test]
    // public function deleteBoardGame(): void {
    //     $client = static::createClient();
    //     $em = static::getContainer()
    //         ->get(EntityManagerInterface::class);

    //     $admin = $this->createAdmin($em);

    //     $client->loginUser($admin);

    //     [$partyGame] = $this->createTestData($em);

    //     $boardGame = new BoardGame();

    //     $boardGame->setTitle("Test");
    //     $boardGame->addPartyGame($partyGame);
    //     $boardGame->setAverageDuration(new DateTime("00:30:00"));
    //     $boardGame->setCopyNumber(1);
    //     $boardGame->setDescription("Test");
    //     $boardGame->setMaxPlayer(4);
    //     $boardGame->setMinAge(6);
    //     $boardGame->setNumberPlayer(0);

    //     $em->persist($boardGame);
    //     $em->flush();

    //     $id = $boardGame->getId();

    //     $em->remove($boardGame);

    //     $em->flush();
        
    //     $em->clear();

    //     $boardGameinDatabase = $em->getRepository(BoardGame::class)
    //     ->find($id);

    //     self::assertNull($boardGameinDatabase);
        
    // }
}