<?php

namespace App\Collector\Provider\OsmLocal;


use App\Collector\Provider\AbstractProvider;
use App\Collector\Provider\DataProviderFile;
use App\Entity\Area;
use DateTime;
use RuntimeException;
use SplFileInfo;
use SplFileObject;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use ZipArchive;

class ZipCodeJson extends AbstractProvider
{
    protected string $apiZipCodesUrlBase = 'http://osm-postcodes:8000/postcodes/';

    protected Area $area;

    public function setArea(Area $area): ZipCodeJson
    {
        $this->area = $area;
        return $this;
    }

    /**
     * Downloads the remote file into the system temp directory
     *
     * @return DataProviderFile Absolute path to the saved file or false on failure
     * @throws RuntimeException
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function fetch(): DataProviderFile
    {
        if (!isset($this->area)) {
            throw new \RuntimeException("Area must be set");
        }

        $client = HttpClient::create();

        $tmpBase = tempnam(sys_get_temp_dir(), 'osmlocal_');
        if ($tmpBase === false) {
            throw new RuntimeException("Unable to get base path");
        }
        $filePath = $tmpBase . '.json';
        rename($tmpBase, $filePath);

        $url = $this->apiZipCodesUrlBase . $this->area->getCode();
        $response = $client->request('GET', $url, [
            'timeout' => 600,
        ]);

        // Ensure non-error status
        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Unexpected HTTP status: " . $status);
        }

        // Save content
        $content = $response->getContent(); // throws on 4xx/5xx
        if (@file_put_contents($filePath, $content) === false) {
            throw new RuntimeException("Unable to write the content to file");
        }


        $fileInfo = new \SplFileInfo($filePath);
        $version = new DateTime()->format('Ymd');

        return new DataProviderFile($fileInfo, $version, $this->getDataSetType());
    }

    public function getDataSetType(): string
    {
        if (!isset($this->area)) {
            throw new \RuntimeException("Area must be set");
        }

        return 'OSM_Postcodes_Area' . $this->area->getCode();
    }


}
