<?php

namespace App\Command;

use DateTime;
use SplFileObject;
use App\Collector\Provider\Anncsu\AddressBookNationalCsv;
use App\Collector\Provider\DataProviderResolver;
use App\Collector\Provider\Exception\LatestFileAlreadyAcquiredException;
use App\Entity\Street;
use App\Repository;
use App\Repository\StreetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;


#[AsCommand(name: 'app:import:streets')]
class ImportStreetsCommand extends Command
{
    use Traits\MemoryUsageTrait;
    use Traits\SkipDownloadOptionTrait;


    public function __construct(
        protected EntityManagerInterface        $em,
        protected DataProviderResolver          $dataProviderResolver,
        protected AddressBookNationalCsv        $addressBookNationalCsvProvider,
        protected Repository\DataFileRepository $dataFileRepository
    )
    {
        parent::__construct();
    }

    public function configure(): void
    {
        $this->addSkipDownloadOption();
    }

    public function __invoke(InputInterface $input, OutputInterface $output): int
    {
        // Invoke the dataset downloader
        if (!$input->getOption('skip-download')) {
            try {
                $this->dataProviderResolver->resolveUpdate(AddressBookNationalCsv::class);
                $output->writeln("Finished updating datasets data");
            } catch (LatestFileAlreadyAcquiredException $e) {
                $output->writeln("Latest file version has been already loaded previously.");
            }
        } else {
            $output->writeln("Skipping download");
        }

        $this->memoryUsage($output);

        // Look for unprocessed data files
        $dataFile = $this->dataFileRepository->findOneBy([
            'dataSetType' => $this->addressBookNationalCsvProvider->getDataSetType(),
            'isImported' => false,
        ], [
            'dateImported' => 'ASC'
        ]);
        if (!$dataFile) {
            $output->writeln("<comment>No new updates available.</comment>");
            return Command::SUCCESS;
        }

        $this->memoryUsage($output);

        $csvFile = new SplFileObject('/import/' . $dataFile->getFilename(), 'r');

        /** @var StreetRepository $streetRepository */
        $streetRepository = $this->em->getRepository(Street::class);

        $output->writeln(sprintf("Using file %s", $csvFile->getRealPath()));

        $outputCallback = fn($message) => $output->writeln(" > " . $message);

        $output->writeln("Loading data...");
        $streetRepository->loadFromAnncsuCsv($csvFile->getRealPath(), $outputCallback);

        $output->writeln("Synchronizing...");
        $streetRepository->processFromAnncsuImport($outputCallback);

        $dataFile->setIsImported(true);
        $dataFile->setDateImported(new DateTime());
        $this->em->flush();

        return Command::SUCCESS;
    }
}
