<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class IstatRegionRecord extends AbstractIstatRecord
{
    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    #[HashProperty]
    public $areaCode; // 8 => "Codice Ripartizione Geografica"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 2)]
    #[HashProperty]
    public $regionCode; //  0 => "Codice Regione"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    #[HashProperty]
    public $regionName; // 10 => "Denominazione Regione"
}
