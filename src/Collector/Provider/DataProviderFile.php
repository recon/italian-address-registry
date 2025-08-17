<?php

namespace App\Collector\Provider;

use Symfony\Component\Finder\SplFileInfo;

class DataProviderFile
{

    protected string $fileName;
    protected string $version;
    protected ?string $hash = null;
    protected \SplFileInfo $fileInfo;

    protected string $dataSetType;

    public function __construct(\SplFileInfo $fileInfo, string $version, string $dataSetType)
    {
        $this->version = $version;
        $this->fileName = $fileInfo->getFilename();
        $this->fileInfo = $fileInfo;
        $this->dataSetType = $dataSetType;
    }

    public function __destruct()
    {
        @unlink($this->fileInfo->getRealPath());
    }

    public function getFileInfo(): \SplFileInfo
    {
        return $this->fileInfo;
    }

    public function getDataSetType(): string
    {
        return $this->dataSetType;
    }

    public function getVersion(): string
    {
        return $this->version;
    }
}
