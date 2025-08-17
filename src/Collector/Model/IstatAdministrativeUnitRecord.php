<?php

namespace App\Collector\Model;

use ReflectionClass;
use Symfony\Component\Validator\Constraints as Assert;

class IstatAdministrativeUnitRecord extends AbstractIstatRecord
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 2)]
    public $regionCode; //  0 => "Codice Regione"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public $provinceCode; // 1 => "Codice dell'Unità territoriale sovracomunale (valida a fini statistici)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public $provinceCodeHistoric; //  2 => "Codice Provincia (Storico)(1)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 3)]
    public $cityProgressiveNumber; // 3 => "Progressivo del Comune (2)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 6, max: 6)]
    public $cityCodeAlphaNumeric; // 4 => "Codice Comune formato alfanumerico"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2)]
    public $cityUniversalName; // 5 => "Denominazione (Italiana e straniera)"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2)]
    public $cityItalianName; // 6 => "Denominazione in italiano"

    public $cityForeignName; // 7 => "Denominazione altra lingua"

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    public $areaCode; // 8 => "Codice Ripartizione Geografica"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    public $areaName; // 9 => "Ripartizione geografica"

    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    public $regionName; // 10 => "Denominazione Regione"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2)]
    public $provinceName; // 11 => "Denominazione dell'Unità territoriale sovracomunale (valida a fini statistici) "

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    public $provinceType; // 12 => "Tipologia di Unità territoriale sovracomunale "

    #[Assert\NotBlank]
    #[Assert\Choice(choices: [true, false, 0, 1, '0', '1', 'true', 'false'])]
    public $cityIsProvinceCapital; // 13 => "Flag Comune capoluogo di provincia/città metropolitana/libero consorzio"

    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 2)]
    public $automotiveAcronym; // 14 => "Sigla automobilistica"

    #[Assert\NotBlank]
    #[Assert\Length(min: 4, max: 6)]
    public $cityCodeNumeric; // 15 => "Codice Comune formato numerico"


    #[Assert\Type('numeric')]
    #[Assert\Length(min: 4, max: 6)]
    public $cityCodeNumeric20102016; // 16 => "Codice Comune numerico con 110 province (dal 2010 al 2016)"

    #[Assert\Type('numeric')]
    #[Assert\Length(min: 4, max: 6)]
    public $cityCodeNumeric20062009; // 17 => "Codice Comune numerico con 107 province (dal 2006 al 2009)"

    #[Assert\Type('numeric')]
    #[Assert\Length(min: 4, max: 6)]
    public $cityCodeNumeric19952005; // 18 => "Codice Comune numerico con 103 province (dal 1995 al 2005)"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 4, max: 4)]
    public $cityCadastralCode; // 19 => "Codice Catastale del comune"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 4)]
    public $cityCodeNUTS1_2021; // 20 => "Codice NUTS1 2021"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 4)]
    public $cityCodeNUTS2_2021;// 21 => "Codice NUTS2 2021 (3)"

    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 5)]
    public $cityCodeNUTS3_2021;// 22 => "Codice NUTS3 2021"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 5)]
    public $cityCodeNUTS1_2024;// 23 => "Codice NUTS1 2024"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 5)]
    public $cityCodeNUTS2_2024;// 24 => "Codice NUTS2 2024 (3)"

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3, max: 5)]
    public $cityCodeNUTS3_2024;// 25 => "Codice NUTS3 2024"

}
