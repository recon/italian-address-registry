<?php

namespace App\Collector\Model;

use App\Collector\Model\Annotation\HashProperty;
use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class IstatProvinceRecord extends AbstractIstatRecord
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 2)]
    #[HashProperty]
    public $regionCode; //  0 => "Codice Regione"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    #[HashProperty]
    public $provinceCode; // 1 => "Codice dell'Unità territoriale sovracomunale (valida a fini statistici)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public $provinceCodeHistoric; //  2 => "Codice Provincia (Storico)(1)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2)]
    #[HashProperty]
    public $provinceName; // 11 => "Denominazione dell'Unità territoriale sovracomunale (valida a fini statistici) "

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    public $provinceType; // 12 => "Tipologia di Unità territoriale sovracomunale"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 2)]
    #[HashProperty]
    public $automotiveAcronym; // 14 => "Sigla automobilistica"
}
