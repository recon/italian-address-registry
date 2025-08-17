<?php

namespace App\Command;

use App\Entity;
use App\Repository;
use ArrayObject;
use DateTime;
use App\Collector\Model\IstatAdministrativeUnitRecord;
use App\Collector\Model\IstatAreaRecord;
use App\Collector\Model\IstatCityRecord;
use App\Collector\Model\IstatProvinceRecord;
use App\Collector\Model\IstatRegionRecord;
use App\Collector\Provider\DataProviderResolver;
use App\Collector\Provider\Exception\LatestFileAlreadyAcquiredException;
use App\Collector\Provider\Istat\AdministrativeUnitsExcel;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(name: 'app:import:administrative-units')]
class ImportAdministrativeUnitsCommand extends Command
{
    use Traits\MemoryUsageTrait;
    use Traits\SkipDownloadOptionTrait;

    public function __construct(
        protected DataProviderResolver          $dataProviderResolver,
        protected DenormalizerInterface         $serializer,
        protected ValidatorInterface            $validator,
        protected AdministrativeUnitsExcel      $istatAdministrativeUnitsExcelProvider,
        protected EntityManagerInterface        $em,
        protected Repository\DataFileRepository $dataFileRepository
    )
    {
        ini_set('memory_limit', '1G');

        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addSkipDownloadOption();
    }

    public function __invoke(InputInterface $input, OutputInterface $output): int
    {
        // Invoke the dataset downloader
        if(!$input->getOption('skip-download')){
            try {
                $this->dataProviderResolver->resolveUpdate(AdministrativeUnitsExcel::class);
                $output->writeln("Finished updating datasets data");
            } catch (LatestFileAlreadyAcquiredException $e) {
                $output->writeln("Latest file version has been already loaded previously.");
            }
        }
        else{
            $output->writeln("Skipping download");
        }


        // Look for unprocessed data files
        $dataFile = $this->dataFileRepository->findOneBy([
            'dataSetType' => $this->istatAdministrativeUnitsExcelProvider->getDataSetType(),
            'isImported' => false,
        ], [
            'dateImported' => 'ASC'
        ]);

        if (!$dataFile) {
            $output->writeln("<comment>No new updates available.</comment>");
            return Command::SUCCESS;
        }

        $this->memoryUsage($output);

        $data = $this->getDataFromDataFile($dataFile);

        // Build and denormalize to models
        list($recordList, $recordListInvalid) = $this->denormalizeData($data);

        // Output general info
        foreach ($recordListInvalid as $invalidRecord) {
            foreach ($invalidRecord['errors'] as $error) {
                /** @var $error ConstraintViolation */
                $output->writeln(sprintf("<error>Invalid record</error>: [%s] (%s -> %s) ",
                    $error->getMessage(), $error->getPropertyPath(), $error->getInvalidValue()
                ));
            }
        }

        $output->writeln("----------");
        $output->writeln(sprintf("Valid record count: %s", $recordList->count()));
        $output->writeln(sprintf("Invalid record count: %s", $recordListInvalid->count()));
        $output->writeln("----------");


        // Extract areas
        $areaList = $this->extractAreas($recordList);
        $output->writeln(sprintf("Extracted areas count: %s", $areaList->count()));

        // Extract regions
        $regionList = $this->extractRegions($recordList);
        $output->writeln(sprintf("Extracted region count: %s", $regionList->count()));

        // Extract provinces
        $provinceList = $this->extractProvinces($recordList);
        $output->writeln(sprintf("Extracted province count: %s", $provinceList->count()));

        // Extract cities
        $cityList = $this->extractCities($recordList);
        $output->writeln(sprintf("Extracted city count: %s", $cityList->count()));


        $output->writeln("----------");
        $this->memoryUsage($output);


        // Sync areas
        /** @var Repository\AreaRepository $areaRepository */
        $areaRepository = $this->em->getRepository(Entity\Area::class);
        $resultStat = $areaRepository->syncIstatRecords($areaList);
        $output->writeln(sprintf("Synchronized Areas     : %s refreshed, %s added, %s inactivated", $resultStat->recordsRefreshed, $resultStat->recordsAdded, $resultStat->recordsInactivated));

        // Sync regions
        /** @var Repository\RegionRepository $regionRepository */
        $regionRepository = $this->em->getRepository(Entity\Region::class);
        $resultStat = $regionRepository->syncIstatRecords($regionList);
        $output->writeln(sprintf("Synchronized Regions   : %s refreshed, %s added, %s inactivated, %s inconsistent", $resultStat->recordsRefreshed, $resultStat->recordsAdded, $resultStat->recordsInactivated, $resultStat->recordsInconsistent));

        // Sync provinces
        /** @var Repository\ProvinceRepository $provinceRepository */
        $provinceRepository = $this->em->getRepository(Entity\Province::class);
        $resultStat = $provinceRepository->syncIstatRecords($provinceList);
        $output->writeln(sprintf("Synchronized Provinces : %s refreshed, %s added, %s inactivated, %s inconsistent", $resultStat->recordsRefreshed, $resultStat->recordsAdded, $resultStat->recordsInactivated, $resultStat->recordsInconsistent));

        // Sync cities
        /** @var Repository\CityRepository $cityRepository */
        $cityRepository = $this->em->getRepository(Entity\City::class);
        $resultStat = $cityRepository->syncIstatRecords($cityList);
        $output->writeln(sprintf("Synchronized Cities    : %s refreshed, %s added, %s inactivated, %s inconsistent", $resultStat->recordsRefreshed, $resultStat->recordsAdded, $resultStat->recordsInactivated, $resultStat->recordsInconsistent));

        $this->memoryUsage($output);


        // Save data file imported status

        $dataFile->setIsImported(true);
        $dataFile->setDateImported(new DateTime());
        $this->em->flush();


        return Command::SUCCESS;
    }


    /**
     * @return \array[][]
     */
    public function getDataFromDataFile(Entity\DataFile $dataFile): array
    {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile('/import/' . $dataFile->getFilename());
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load('/import/' . $dataFile->getFilename());

        $sheet = $spreadsheet->getSheet($spreadsheet->getFirstSheetIndex());
        $data = $sheet->toArray();

        return $data;
    }


    /**
     * @param array $data
     * @return array{
     *     0: IstatAdministrativeUnitRecord,
     *     1: array{
     *         0: IstatAdministrativeUnitRecord,
     *         1: ConstraintViolationListInterface
     *     }
     * }
     * @throws \Symfony\Component\Serializer\Exception\ExceptionInterface
     */
    public function denormalizeData(array $data): array
    {
        /** @var IstatAdministrativeUnitRecord[] $recordList */
        $recordList = new ArrayObject();
        $recordListInvalid = new ArrayObject();

        $modelProperties = IstatAdministrativeUnitRecord::getPropertyList();

        foreach ($data as $k => $dataRecord) {
            if ($k === 0 && $dataRecord[0] == 'Codice Regione') {
                // it is the header, ok to skip
                continue;
            }
            $dataRecord = array_combine($modelProperties, $dataRecord);
            $obj = $this->serializer->denormalize($dataRecord, IstatAdministrativeUnitRecord::class);

            $errors = $this->validator->validate($obj);
            if (count($errors) > 0) {
                $recordListInvalid->append([
                    'record' => $obj,
                    'errors' => $errors
                ]);
                continue;
            }

            $recordList->append($obj);
        }

        return array($recordList, $recordListInvalid);
    }

    /**
     * @param IstatAdministrativeUnitRecord[] $recordList
     * @return ArrayObject
     * @throws \Symfony\Component\Serializer\Exception\ExceptionInterface
     */
    public function extractAreas(ArrayObject $recordList): ArrayObject
    {
        $areaList = new ArrayObject();

        foreach ($recordList as $record) {
            if (!$areaList->offsetExists($record->areaCode)) {
                $area = $this->serializer->denormalize($record, IstatAreaRecord::class);
                $areaList->offsetSet($record->areaCode, $area);
            }
        }

        return $areaList;
    }

    /**
     * @param IstatAdministrativeUnitRecord[] $recordList
     * @return ArrayObject
     * @throws \Symfony\Component\Serializer\Exception\ExceptionInterface
     */
    public function extractRegions(ArrayObject $recordList): ArrayObject
    {
        $regionList = new ArrayObject();

        foreach ($recordList as $record) {
            if (!$regionList->offsetExists($record->regionCode)) {
                $region = $this->serializer->denormalize($record, IstatRegionRecord::class);
                $regionList->offsetSet($record->regionCode, $region);
            }
        }

        return $regionList;
    }

    /**
     * @param IstatAdministrativeUnitRecord[] $recordList
     * @return ArrayObject
     * @throws \Symfony\Component\Serializer\Exception\ExceptionInterface
     */
    public function extractProvinces(ArrayObject $recordList): ArrayObject
    {
        $provinceList = new ArrayObject();

        foreach ($recordList as $record) {
            if (!$provinceList->offsetExists($record->provinceCode)) {
                $province = $this->serializer->denormalize($record, IstatProvinceRecord::class);
                $provinceList->offsetSet($record->provinceCode, $province);
            }
        }

        return $provinceList;
    }

    /**
     * @param IstatAdministrativeUnitRecord[] $recordList
     * @return ArrayObject
     * @throws \Symfony\Component\Serializer\Exception\ExceptionInterface
     */
    public function extractCities(ArrayObject $recordList): ArrayObject
    {
        $cityList = new ArrayObject();

        foreach ($recordList as $record) {
            if (!$cityList->offsetExists($record->cityCodeNumeric)) {
                $city = $this->serializer->denormalize($record, IstatCityRecord::class);
                $cityList->offsetSet($record->cityCodeNumeric, $city);
            }
        }

        return $cityList;
    }

}
