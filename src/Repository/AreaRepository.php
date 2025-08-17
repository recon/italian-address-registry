<?php

namespace App\Repository;

use App\Collector\Model\IstatAreaRecord;
use App\Entity\Area;
use App\Repository\Synchronization\Stat;
use ArrayObject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Area>
 */
class AreaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Area::class);
    }

    /**
     * @param array<IstatAreaRecord>
     * @return void
     */
    public function syncIstatRecords(ArrayObject $istatAreaRecordList): Stat
    {
        $em = $this->getEntityManager();
        $stat = new Stat();

        // load existing DB areas keyed by code
        $dbAreas = $this->findAll();
        $dbAreasByCode = [];
        foreach ($dbAreas as $area) {
            $dbAreasByCode[(int)$area->getCode()] = $area;
        }

        // process raw areas - insert or update
        /** @var IstatAreaRecord $istatArea */
        foreach ($istatAreaRecordList as $istatArea) {
            $code = (int)$istatArea->areaCode;

            if (isset($dbAreasByCode[$code])) {
                // update existing
                $dbArea = $dbAreasByCode[$code];
                $dbArea->setName($istatArea->areaName);
                $dbArea->setIsActive(true);

                unset($dbAreasByCode[$code]);
                $stat->recordsRefreshed++;
            } else {
                // New record
                $newArea = new Area();
                $newArea->setCode($istatArea->areaCode);
                $newArea->setName($istatArea->areaName);
                $newArea->setFriendlyName($istatArea->areaName);
                $newArea->setIsActive(true);

                $em->persist($newArea);
                $stat->recordsAdded++;
            }
        }

        // mark missing DB records as inactive
        foreach ($dbAreasByCode as $missingArea) {
            $missingArea->setIsActive(false);
            $stat->recordsInactivated++;
        }

        $em->flush();

        return $stat;
    }

    //    /**
    //     * @return Area[] Returns an array of Area objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Area
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
