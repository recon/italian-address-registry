<?php

namespace App\Collector\Provider\Istat;


use App\Collector\Provider\AbstractProvider;
use App\Collector\Provider\DataProviderFile;
use DateTime;
use RuntimeException;
use SplFileObject;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class AdministrativeUnitsExcel extends AbstractProvider
{
    protected string $url = 'https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.xls';

    /**
     * Downloads the remote file into the system temp directory.
     *
     * @return false|string Absolute path to the saved file or false on failure
     * @throws RuntimeException
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function fetch(): DataProviderFile
    {
        $client = HttpClient::create();

        // Create a temp filename
        $tmpBase = tempnam(sys_get_temp_dir(), 'istat_');
        if ($tmpBase === false) {
            return false;
        }
        $filePath = $tmpBase . '.xls';
        @rename($tmpBase, $filePath);

        $response = $client->request('GET', $this->url, [
            'timeout' => 30,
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
        $version = $this->introspectFileVersion($fileInfo);

        return new DataProviderFile($fileInfo, $version, $this->getDataSetType());
    }

    public function getDataSetType(): string
    {
        return 'ISTAT_AdministrativeUnits_Latest';
    }

    protected function introspectFileVersion(\SplFileInfo $fileInfo): string
    {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($fileInfo->getRealPath());
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($fileInfo->getRealPath());
        $title = $spreadsheet->getActiveSheet()->getTitle();

        if (!preg_match('/\d{2}_\d{2}_20\d{2}/', $title, $matches)) {
            throw new \RuntimeException("Unable to introspect the file version. Sheet title does not match expected format");
        }

        if (!($date = DateTime::createFromFormat("d_m_Y", $matches[0]))) {
            throw new \RuntimeException("Unable to introspect the file version. Unable to parse the date in the sheet title");
        }

        return $date->format('Ymd');
    }


}
