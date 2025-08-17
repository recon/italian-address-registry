<?php

namespace App\Collector;

use RuntimeException;
use SplFileObject;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use ZipArchive;

class AnncsuAddressBookCsvCollector
{
    protected string $url = 'https://anncsu.open.agenziaentrate.gov.it/age-inspire/opendata/anncsu/getds.php?INDIR_ITA';

    public function __construct(protected Filesystem $fs)
    {
    }

    /**
     * Downloads the remote file into the system temp directory.
     *
     * @return SplFileObject Absolute path to the saved file or false on failure
     * @throws RuntimeException
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function fetch(): SplFileObject
    {


        // search the source file in extracted files
        $sourceFileObject = null;
        foreach ($extractedFiles as $file) {
            if (str_ends_with(strtolower($file), '.csv')) {
                $this->fs->copy('./var/data/' . $file, $sourceFileName = '/import/' . $file);
                $sourceFileObject = new SplFileObject($sourceFileName, 'r');
            }

            $this->fs->remove('./var/data/' . $file);
        }

        if (!is_null($sourceFileObject)) {
            return $sourceFileObject;
        }

        throw new \RuntimeException('No CSV file found in ZIP archive.');
    }
}
