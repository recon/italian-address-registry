<?php

namespace App\Collector\Provider\Anncsu;


use App\Collector\Provider\AbstractProvider;
use App\Collector\Provider\DataProviderFile;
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

class AddressBookNationalCsv extends AbstractProvider
{
    protected string $url = 'https://anncsu.open.agenziaentrate.gov.it/age-inspire/opendata/anncsu/getds.php?INDIR_ITA';

    /**
     * Downloads the remote file into the system temp directory.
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
        $client = HttpClient::create();

        $tmpBase = tempnam(sys_get_temp_dir(), 'anncsu_address_');
        if ($tmpBase === false) {
            throw new RuntimeException("Unable to get base path");
        }
        $zipFile = $tmpBase . '.zip';
        rename($tmpBase, $zipFile);


        $response = $client->request('GET', $this->url, [
            'timeout' => 0, // allow long downloads
        ]);

        $fh = fopen($zipFile, 'w');
        if ($fh === false) {
            throw new RuntimeException('Cannot open target file for writing: ' . $zipFile);
        }

        try {
            foreach ($client->stream($response, 60) as $chunk) {
                if ($chunk->isTimeout()) {
                    // decide: continue waiting, log, or increase timeout if needed
                    // continue to keep waiting for more data
                    continue;
                }

                if ($chunk->isFirst()) {
                    $status = $response->getStatusCode();
                    if ($status >= 400) {
                        throw new RuntimeException("Bad HTTP status: $status");
                    }
                }

                if ($chunk->isLast()) {
                    // final chunk (may contain content)
                    $content = $chunk->getContent(false);
                    if ($content !== '') {
                        fwrite($fh, $content);
                    }
                    break;
                }

                // normal data chunk
                $content = $chunk->getContent(); // may throw TransportExceptionInterface on network error
                if ($content !== '') {
                    fwrite($fh, $content);
                }
            }
        } catch (TransportExceptionInterface $e) {
            // network error
            throw $e;
        } finally {
            fclose($fh);
        }


        // extract ZIP
        $zip = new ZipArchive();
        if ($zip->open($zipFile) === true) {
            $zip->extractTo('/tmp/');
            $extractedFiles = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $extractedFiles[] = $zip->getNameIndex($i);
            }
            $zip->close();
        } else {
            throw new RuntimeException('Failed to open ZIP file.');
        }

        @unlink($zipFile);


        // search the source file in extracted files
        $sourceFileInfo = null;
        foreach ($extractedFiles as $file) {
            if (str_ends_with(strtolower($file), '.csv')) {
                $sourceFileInfo = new SplFileInfo('/tmp/' . $file);
            } else {
                @unlink($file);
            }
        }

        if (is_null($sourceFileInfo)) {
            throw new RuntimeException("Expected csv file not found in archive");
        }

        $version = $this->introspectFileVersion($sourceFileInfo);

        return new DataProviderFile($sourceFileInfo, $version, $this->getDataSetType());
    }

    public function getDataSetType(): string
    {
        return 'ANNCSU_AddressBook_National_Latest';
    }

    protected function introspectFileVersion(SplFileInfo $fileInfo): string
    {
        if (!preg_match('/\d{4}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])/', $fileInfo->getFilename(), $matches)) {
            throw new RuntimeException("Unable to introspect the file version. File name does not match the expected format");
        }

        if (!($date = DateTime::createFromFormat("Ymd", $matches[0]))) {
            throw new RuntimeException("Unable to introspect the file version. Unable to parse the date in the filename");
        }

        return $date->format('Ymd');
    }

}
