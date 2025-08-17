<?php

namespace App\Collector\Provider;

abstract class AbstractProvider
{
    abstract public function fetch(): DataProviderFile;

    abstract public function getDataSetType(): string;
}
