<?php

namespace App\Repository;

use App\Collector\Model\IstatCityRecord;
use App\Entity\Area;
use App\Entity\City;
use App\Entity\Province;
use App\Repository\Synchronization\Stat;
use ArrayObject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<City>
 */
class CityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, City::class);
    }

    public function getCitiesByArea(Area $area)
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('c')
            ->from(City::class, 'c')
            ->join('c.province', 'p')
            ->join('p.region', 'r')
            ->join('r.area', 'a')
            ->where('a.id = :areaId')
            ->setParameter('areaId', $area->getId());

        $cities = $qb->getQuery()->getResult();

        return $cities;
    }

    public function searchCitiesByAreaAndName(Area $area, $searchName)
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('c')
            ->from(City::class, 'c')
            ->join('c.province', 'p')
            ->join('p.region', 'r')
            ->join('r.area', 'a')
            ->where('a.id = :areaId')
            ->andWhere("LOWER(REGEXP_REPLACE(c.nameUniversal, '[^a-zA-Z0-9]', '')) LIKE :name")
            ->setParameter('areaId', $area->getId())
            ->setParameter('name', preg_replace('/[^a-zA-Z0-9]/', '%', strtolower($searchName)));

        $cities = $qb->getQuery()->getResult();

        return $cities;
    }

    /**
     * @param array<IstatCityRecord>
     * @return Stat
     */
    public function syncIstatRecords(ArrayObject $istatCitiesList): Stat
    {
        $em = $this->getEntityManager();
        $stat = new Stat();

        // load existing provinces keyed by the province code
        $provinces = $em->getRepository(Province::class)->findAll();
        $dbProvinces = [];
        foreach ($provinces as $province) {
            $dbProvinces[(int)$province->getCode()] = $province;
        }

        // load existing DB cities keyed by code
        $dbCities = $this->findAll();
        $dbCitiesByCode = [];
        foreach ($dbCities as $city) {
            $dbCitiesByCode[$city->getCodeAlphanumeric()] = $city;
        }

        // process imported regions - insert or update
        /** @var IstatCityRecord $istatCity */
        foreach ($istatCitiesList as $istatCity) {
            $code = $istatCity->cityCodeAlphaNumeric;
            $provinceCode = (int)$istatCity->provinceCode;

            if (!array_key_exists($provinceCode, $dbProvinces)) {
                $stat->recordsInconsistent++;
                continue;
            }

            if (isset($dbCitiesByCode[$code])) {
                // update existing
                $dbCity = $dbCitiesByCode[$code];
                $dbCity->setIsActive(true)
                    ->setNameUniversal($istatCity->cityUniversalName)
                    ->setNameForeign($istatCity->cityUniversalName)
                    ->setProvince($dbProvinces[$provinceCode]);

                unset($dbCitiesByCode[$code]);
                $stat->recordsRefreshed++;
            } else {
                // new record
                $newCity = new City();
                $newCity->setIsActive(true)
                    ->setCadastralCode($istatCity->cityCadastralCode)
                    ->setCodeAlphanumeric($istatCity->cityCodeAlphaNumeric)
                    ->setCodeNumeric($istatCity->cityCodeNumeric)
                    ->setNameUniversal($istatCity->cityUniversalName)
                    ->setFriendlyName($istatCity->cityUniversalName)
                    ->setNameForeign($istatCity->cityUniversalName)
                    ->setIsProvinceCapital(!!$istatCity->cityIsProvinceCapital)
                    ->setIstatProgressiveNumber($istatCity->cityProgressiveNumber)
                    ->setCodeNumeric19952005($istatCity->cityCodeNumeric19952005)
                    ->setCodeNumeric20062009($istatCity->cityCodeNumeric20062009)
                    ->setCodeNumeric20102016($istatCity->cityCodeNumeric20102016)
                    ->setNuts12021($istatCity->cityCodeNUTS1_2021)
                    ->setNuts12024($istatCity->cityCodeNUTS1_2024)
                    ->setNuts22021($istatCity->cityCodeNUTS2_2021)
                    ->setNuts22024($istatCity->cityCodeNUTS2_2024)
                    ->setNuts32021($istatCity->cityCodeNUTS3_2021)
                    ->setNuts32024($istatCity->cityCodeNUTS3_2024)
                    ->setProvince($dbProvinces[$provinceCode]);

                $em->persist($newCity);
                $stat->recordsAdded++;
            }
        }

        $em->flush();

        // mark missing DB records as inactive
        foreach ($dbCitiesByCode as $missingCities) {
            $missingCities->setIsActive(false);
            $stat->recordsInactivated++;
        }

        $em->flush();

        return $stat;
    }
}
