<?php

namespace App\Repository;

use App\Collector\Model\IstatProvinceRecord;
use App\Entity\Province;
use App\Entity\Region;
use App\Repository\Synchronization\Stat;
use ArrayObject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Province>
 */
class ProvinceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Province::class);
    }

    /**
     * @param array<IstatProvinceRecord>
     * @return void
     */
    public function syncIstatRecords(ArrayObject $istatProvinceList): Stat
    {
        $em = $this->getEntityManager();
        $stat = new Stat();

        // load existing provinces keyed by the province code
        $regions = $em->getRepository(Region::class)->findAll();
        $dbRegions = [];
        foreach ($regions as $region) {
            $dbRegions[(int)$region->getCode()] = $region;
        }

        // load existing DB provinces keyed by code
        $dbProvinces = $this->findAll();
        $dbProvincesByCode = [];
        foreach ($dbProvinces as $province) {
            $dbProvincesByCode[(int)$province->getCode()] = $province;
        }

        // process imported regions - insert or update
        /** @var IstatProvinceRecord $istatProvince */
        foreach ($istatProvinceList as $istatProvince) {
            $code = (int)$istatProvince->provinceCode;
            $regionCode = (int)$istatProvince->regionCode;

            if (!array_key_exists($regionCode, $dbRegions)) {
                $stat->recordsInconsistent++;
                continue;
            }

            if (isset($dbProvincesByCode[$code])) {
                // update existing
                $dbProvince = $dbProvincesByCode[$code];
                $dbProvince->setName($istatProvince->provinceName);
                $dbProvince->setIsActive(true);
                $dbProvince->setRegion($dbRegions[$regionCode]);

                unset($dbProvincesByCode[$code]);
                $stat->recordsRefreshed++;
            } else {
                // new record
                $newProvince = new Province();
                $newProvince->setCode($istatProvince->provinceCode);
                $newProvince->setCodeHistoric($istatProvince->provinceCodeHistoric);
                $newProvince->setName($istatProvince->provinceName);
                $newProvince->setFriendlyName($istatProvince->provinceName);
                $newProvince->setAutomotiveAcronym($istatProvince->automotiveAcronym);
                $newProvince->setType($istatProvince->provinceType);
                $newProvince->setRegion($dbRegions[$regionCode]);
                $newProvince->setIsActive(true);

                $em->persist($newProvince);
                $stat->recordsAdded++;
            }
        }

        // mark missing DB records as inactive
        foreach ($dbProvincesByCode as $missingProvince) {
            $missingProvince->setIsActive(false);
            $stat->recordsInactivated++;
        }

        $em->flush();

        return $stat;
    }
}
