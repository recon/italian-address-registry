<?php

namespace App\Collector\Provider;


use App\Collector\Provider\Exception\LatestFileAlreadyAcquiredException;
use App\Entity\DataFile;
use App\Repository\DataFileRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Filesystem\Filesystem;

class DataProviderResolver
{

    public function __construct(
        protected ContainerInterface     $container,
        protected Filesystem             $fs,
        protected EntityManagerInterface $em,
        protected DataFileRepository     $dataFileRepository
    )
    {
    }

    /**
     * @param string $class
     * @return AbstractProvider
     */
    public function getProvider(string $class): AbstractProvider
    {
        /** @var AbstractProvider $provider */
        return $this->container->get($class);
    }

    /**
     * @param $class string
     * @return void
     * @throws LatestFileAlreadyAcquiredException
     */
    public function resolveUpdate(string $class): void
    {
        /** @var AbstractProvider $provider */
        $provider = $this->getProvider($class);

        $dataProviderFile = $provider->fetch();

        // Check if file version already exists

        $existingDataFile = $this->dataFileRepository->findOneBy([
            'version' => $dataProviderFile->getVersion(),
            'dataSetType' => $dataProviderFile->getDataSetType()
        ]);

        if ($existingDataFile) {
            throw new LatestFileAlreadyAcquiredException("Latest version already processed");
        }

        // Copy file to import directory
        $permanentFilename = sprintf("%s_%s.%s",
            $dataProviderFile->getDataSetType(),
            $dataProviderFile->getVersion(),
            $dataProviderFile->getFileInfo()->getExtension()
        );

        $this->fs->copy(
            $dataProviderFile->getFileInfo()->getRealPath(),
            '/import/' . $permanentFilename
        );

        // Save new DataFile
        $dataFile = new DataFile()
            ->setDateAcquired(new \DateTime())
            ->setFilename($permanentFilename)
            ->setVersion($dataProviderFile->getVersion())
            ->setDataSetType($dataProviderFile->getDataSetType())
            ->setIsImported(false);

        $this->em->persist($dataFile);
        $this->em->flush();
    }
}
