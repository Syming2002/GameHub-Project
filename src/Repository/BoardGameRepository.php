<?php

namespace App\Repository;

use App\Entity\BoardGame;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BoardGame>
 */
class BoardGameRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BoardGame::class);
    }

    /**
    * @return BoardGame[] Returns an array of BoardGame objects
    */
   public function isBoardGameFull(int $boardGameId): array
   {
       return $this->createQueryBuilder('b')
           ->andWhere('b.numberPlayer >= b.maxPlayer')
           ->andWhere('b.id = :boardGameId')
           ->setParameter('boardGameId', $boardGameId)
           ->getQuery()
           ->getResult()
       ;
   }

//    /**
//     * @return BoardGame[] Returns an array of BoardGame objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?BoardGame
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
