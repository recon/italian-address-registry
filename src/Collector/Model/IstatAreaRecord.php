<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class IstatAreaRecord extends AbstractIstatRecord
{

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    #[HashProperty]
    public $areaCode; // 8 => "Codice Ripartizione Geografica"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    #[HashProperty]
    public $areaName; // 9 => "Ripartizione geografica"

}
