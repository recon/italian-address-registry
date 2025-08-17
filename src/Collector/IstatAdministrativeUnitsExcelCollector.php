<?php

namespace App\Collector;

use RuntimeException;
use SplFileObject;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class IstatAdministrativeUnitsExcelCollector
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
    public function fetch(): false|SplFileObject
    {
        $client = HttpClient::create();

        // Create a temp filename and keep a meaningful extension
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

        return new SplFileObject($filePath, 'r');
    }
}
