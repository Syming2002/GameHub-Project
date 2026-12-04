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
     * @return BoardGame[]
     */
    public function findByCategoryName(?string $categoryName = null): array
    {
        $queryBuilder = $this->createQueryBuilder('boardGame')
            ->leftJoin('boardGame.category', 'category')
            ->addSelect('category');

        if ($categoryName !== null && $categoryName !== '') {
            $queryBuilder
                ->andWhere('category.categoryName = :categoryName')
                ->setParameter('categoryName', $categoryName);
        }

        return $queryBuilder->getQuery()->getResult();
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
