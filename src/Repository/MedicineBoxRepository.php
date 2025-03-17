<?php

namespace App\Repository;

use App\Entity\MedicineBox;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MedicineBox>
 */
class MedicineBoxRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MedicineBox::class);
    }

    public function findAllQuantityById($id): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->setParameter(':id', $id)
            ->where('b.idMed = :id')
            ->andWhere('b.arrivalDate <= CURRENT_TIMESTAMP()')
            ->andWhere('b.expirationDate > CURRENT_TIMESTAMP()')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findArrivalDateById($id): ?string
    {
        return $this->createQueryBuilder('b')
            ->select('DISTINCT MAX(b.arrivalDate) AS arrivalDate')
            ->setParameter(':id', $id)
            ->where('b.idMed = :id')
            ->andWhere('b.arrivalDate <= CURRENT_TIMESTAMP()')
            ->getQuery()
            ->getSingleScalarResult();
    }

    //    /**
    //     * @return MedicineBox[] Returns an array of MedicineBox objects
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

    //    public function findOneBySomeField($value): ?MedicineBox
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
