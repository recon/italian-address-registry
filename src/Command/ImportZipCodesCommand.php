<?php

namespace App\Command;

use DateTime;
use App\Collector\Model\OsmLocalZipCodeRecord;
use App\Collector\Model\OsmLocalZipCodeRecordFactory;
use App\Collector\Provider\DataProviderResolver;
use App\Collector\Provider\Exception\LatestFileAlreadyAcquiredException;
use App\Collector\Provider\OsmLocal\ZipCodeJson;
use App\Entity\Area;
use App\Entity\City;
use App\Entity\ZipCode;
use App\Repository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use JsonMachine\Items;
use JsonMachine\JsonDecoder\DecodingError;
use JsonMachine\JsonDecoder\ErrorWrappingDecoder;
use JsonMachine\JsonDecoder\ExtJsonDecoder;


#[AsCommand(name: 'app:import:zip-codes')]
class ImportZipCodesCommand extends Command
{
    use Traits\MemoryUsageTrait;
    use Traits\SkipDownloadOptionTrait;

    public function __construct(
        protected EntityManagerInterface        $em,
        protected DataProviderResolver          $dataProviderResolver,
        protected OsmLocalZipCodeRecordFactory  $osmLocalZipCodeRecordFactory,
        protected Repository\DataFileRepository $dataFileRepository,
        protected Repository\AreaRepository     $areaRepository,
        protected Repository\CityRepository     $cityRepository,
        protected Repository\ZipCodeRepository  $zipCodeRepository
    )
    {
        ini_set('memory_limit', '1G');

        parent::__construct();
    }

    public function configure(): void
    {
        $this->addSkipDownloadOption();
    }

    public function __invoke(InputInterface $input, OutputInterface $output): int
    {

        $areas = $this->areaRepository->findAll();

        /** @var Area $area */
        foreach ($areas as $area) {
            $output->writeln(sprintf("Handling area: %d %s", $area->getCode(), $area->getName()));

            /** @var ZipCodeJson $provider */
            $provider = $this->dataProviderResolver->getProvider(ZipCodeJson::class);
            $provider->setArea($area);

            // Download data set
            if (!$input->getOption('skip-download')) {
                try {
                    $this->dataProviderResolver->resolveUpdate(ZipCodeJson::class);
                    $output->writeln("<comment>Dataset updated.</comment>");
                } catch (LatestFileAlreadyAcquiredException $e) {
                    $output->writeln("<comment>Latest file already acquired.</comment>");
                }
            } else {
                $output->writeln("Skipping download");
            }

            // Look for unprocessed data files
            $dataFile = $this->dataFileRepository->findOneBy([
                'dataSetType' => $provider->getDataSetType(),
                'isImported' => false,
            ], [
                'dateImported' => 'ASC'
            ]);

            if (!$dataFile) {
                $output->writeln("<comment>No new updates available.</comment>");
                continue;
            }

            $output->writeln("Handling file " . $dataFile->getFilename());
            $this->importDataFile($dataFile, $area, $output);

            $this->memoryUsage($output);

            $dataFile = $this->dataFileRepository->findOneBy(['id' => $dataFile->getId()]);
            $dataFile->setIsImported(true);
            $dataFile->setDateImported(new DateTime());
            $this->em->flush();
        }


        return Command::SUCCESS;
    }


    /**
     * @param \App\Entity\DataFile $dataFile
     * @param Area $area
     * @param OutputInterface $output
     * @return void
     * @throws \JsonMachine\Exception\InvalidArgumentException
     */
    protected function importDataFile(\App\Entity\DataFile $dataFile, Area $area, OutputInterface $output): void

    {
        /** @var OsmLocalZipCodeRecord[] $osmLocalZipCodeList */
        $osmLocalZipCodeList = [];

        // Load JSON
        $items = Items::fromFile(
            '/import/' . $dataFile->getFilename(),
            [
                'pointer' => '/postcodes',
                'decoder' => new ErrorWrappingDecoder(new ExtJsonDecoder())
            ]
        );


        // Create the record model list
        foreach ($items as $postcode => $item) {
            if ($postcode instanceof DecodingError || $postcode instanceof DecodingError) {
                continue;
            }

            try {
                $zipCodeStruct = $this->osmLocalZipCodeRecordFactory->factory($postcode, $item->cities);
                $osmLocalZipCodeList[] = $zipCodeStruct;
            } catch (\Exception $e) {
                $output->writeln(sprintf("<error>ZipCode load error</error>: %s: %s", $postcode, $e->getMessage()));
            }
        }

        $output->writeln(sprintf("<info>Zipcode records count</info>: %s", count($osmLocalZipCodeList)));

        $cities = $this->cityRepository->getCitiesByArea($area);
        $output->writeln(sprintf("<info>Cities in area count</info>: %s", count($cities)));

        // Synchronize
        foreach ($osmLocalZipCodeList as $zipCodeRecord) {
            /** @var City[] $cities */
            $cities = [];
            $output->writeln(sprintf("Handling zipcodes: %s", implode(' ', $zipCodeRecord->zipCodes)));
            foreach ($zipCodeRecord->cities as $cityString) {
                $foundCities = $this->cityRepository->searchCitiesByAreaAndName($area, $cityString);
                $output->writeln(sprintf("  Searching: %s %s", $cityString, count($foundCities)));
                $cities = array_merge($cities, $foundCities);
            }

            foreach ($zipCodeRecord->zipCodes as $zipCodeString) {
                $zipCode = $this->zipCodeRepository->findOneBy(['zipcode' => $zipCodeString]);
                if (!$zipCode) {
                    $zipCode = new ZipCode()
                        ->setZipcode($zipCodeString);
                    $this->em->persist($zipCode);
                    $this->em->flush();
                    $output->writeln(sprintf("  Creating ZipCode entity %s", $zipCodeString));
                }

                $currentIds = array_map(fn($city) => $city->getId(), $zipCode->getCities()->toArray());
                $newIds = array_map(fn($city) => $city->getId(), $cities);
                $toAddIds = array_diff($newIds, $currentIds);
                $toRemoveIds = array_diff($currentIds, $newIds);

                // add missing associations
                foreach ($cities as $city) {
                    if (in_array($city->getId(), $toAddIds, true)) {
                        $output->writeln(sprintf("  Add %s to %s %s", $zipCodeString, $city->getId(), $city->getNameUniversal()));
                        $zipCode->addCity($city);
                    }
                }

                // remove obsolete associations
                foreach ($cities as $city) {
                    if (in_array($city->getId(), $toRemoveIds, true)) {
                        $output->writeln(sprintf("  Remove %s from %s %s", $zipCodeString, $city->getId(), $city->getNameUniversal()));
                        $zipCode->removeCity($city);
                    }
                }

                $this->em->flush();
            }

            // using aggressive cleaning to improve performance
            $this->em->clear();
        }
    }
}
