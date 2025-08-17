<?php

namespace App\Repository;

use App\Collector\Model\IstatAreaRecord;
use App\Collector\Model\IstatRegionRecord;
use App\Entity\Area;
use App\Entity\Region;
use App\Repository\Synchronization\Stat;
use ArrayObject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Region>
 */
class RegionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Region::class);
    }

    /**
     * @param array<IstatAreaRecord>
     * @return void
     */
    public function syncIstatRecords(ArrayObject $istatRegionRecord): Stat
    {
        $em = $this->getEntityManager();
        $stat = new Stat();

        // load existing areas keyed by the same area code
        $areas = $em->getRepository(Area::class)->findAll();
        $dbAreas = [];
        foreach ($areas as $area) {
            $dbAreas[$area->getCode()] = $area;
        }

        // load existing DB regions keyed by code
        $dbRegions = $this->findAll();
        $dbRegionsByCode = [];
        foreach ($dbRegions as $region) {
            $dbRegionsByCode[(int)$region->getCode()] = $region;
        }

        // process imported regions - insert or update
        /** @var IstatRegionRecord $istatRegion */
        foreach ($istatRegionRecord as $istatRegion) {
            $code = (int)$istatRegion->regionCode;
            $areaCode = (int)$istatRegion->areaCode;

            if (!array_key_exists($areaCode, $dbAreas)) {
                $stat->recordsInconsistent++;
                continue;
            }

            if (isset($dbRegionsByCode[$code])) {
                // update existing
                $dbRegion = $dbRegionsByCode[$code];
                $dbRegion->setName($istatRegion->regionName);
                $dbRegion->setIsActive(true);
                $dbRegion->setArea($dbAreas[$areaCode]);

                unset($dbRegionsByCode[$code]);
                $stat->recordsRefreshed++;
            } else {
                // new record
                $newRegion = new Region();
                $newRegion->setCode($istatRegion->regionCode);
                $newRegion->setName($istatRegion->regionName);
                $newRegion->setFriendlyName($istatRegion->regionName);
                $newRegion->setArea($dbAreas[$areaCode]);
                $newRegion->setIsActive(true);

                $em->persist($newRegion);
                $stat->recordsAdded++;
            }
        }

        // mark missing DB records as inactive
        foreach ($dbRegionsByCode as $missingRegion) {
            $missingRegion->setIsActive(false);
            $stat->recordsInactivated++;
        }

        $em->flush();

        return $stat;
    }
}
