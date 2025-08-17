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

class IstatAdministrativeUnitsExcelLocalCollector
{

    protected string $filePath = './var/data/Elenco-comuni-italiani.xlsx';


    public function __construct(protected Filesystem $filesystem)
    {
    }

    /**
     * Downloads the remote file into the system temp directory.
     *
     * @return false|string Absolute path to the saved file or false on failure
     * @throws RuntimeException
     */
    public function fetch(): false|SplFileObject
    {
        if (!$this->filesystem->exists($this->filePath)) {
            throw new \RuntimeException("Local file does not exist");
        }

        return new SplFileObject($this->filePath, 'r');
    }
}
