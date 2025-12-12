<?php

namespace App\Repository;

use App\Entity\Place;
use App\Entity\Carshare;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<Carshare>
 */
class CarshareRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Carshare::class);
    }
    public function searchTravels(?Place $departureCity, ?Place $arrivalCity, ?\DateTime $date = null)
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.car', 'car')
            ->leftJoin('c.userCreator', 'u')
            ->addSelect('car', 'u')
            ->where('c.statut = :statut')
            ->andWhere('c.seat > 0')
            ->setParameter('statut', false); 

        if ($departureCity) {
            $qb->andWhere('c.departureCity = :departureCity')
               ->setParameter('departureCity', $departureCity);
        }

        if ($arrivalCity) {
            $qb->andWhere('c.arrivalCity = :arrivalCity')
               ->setParameter('arrivalCity', $arrivalCity);
        }

        if ($date) {
            $qb->andWhere('c.departureDate >= :date')
               ->setParameter('date', $date);
        } else {
            $qb->andWhere('c.departureDate >= :today')
               ->setParameter('today', new \DateTime('today'));
        }

        $qb->orderBy('c.departureDate', 'ASC')
           ->addOrderBy('c.departureTime', 'ASC');

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Carshare[] Returns an array of Carshare objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Carshare
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
