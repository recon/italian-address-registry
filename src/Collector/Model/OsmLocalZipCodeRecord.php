<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class OsmLocalZipCodeRecord extends AbstractIstatRecord
{
    public array $zipCodes = [];

    public array $cities = [];
}
