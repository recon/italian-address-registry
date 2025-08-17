<?php

namespace App\Entity;

use App\Repository\StreetNumberRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @OA\Schema(
 *      schema="StreetNumber",
 *      type="object",
 *      @OA\Property(property="id", type="integer"),
 *      @OA\Property(property="civicNumber", type="string"),
 *      @OA\Property(property="exponent", type="string"),
 *      @OA\Property(property="metric", type="string"),
 *      @OA\Property(property="progressiveNumber", type="string"),
 *      @OA\Property(property="isActive", type="boolean")
 *  )
 */
#[ORM\Entity(repositoryClass: StreetNumberRepository::class)]
#[ORM\Index(name: 'ix_street_number_civic_number_exp_metric', fields: ['id', 'civicNumber', 'exponent', 'metric'])]
class StreetNumber
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['streetnumber:list'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'streetNumbers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Street $street = null;

    #[ORM\Column(length: 63, nullable: true)]
    #[Groups(['streetnumber:list'])]
    private ?string $civicNumber = null;

    #[ORM\Column(length: 63, nullable: true)]
    #[Groups(['streetnumber:list'])]
    private ?string $exponent = null;

    #[ORM\Column(length: 63, nullable: true)]
    #[Groups(['streetnumber:list'])]
    private ?string $metric = null;

    #[ORM\Column(length: 20)]
    #[Groups(['streetnumber:list'])]
    private ?string $progressiveNumber = null;

    #[ORM\Column]
    #[Groups(['streetnumber:list'])]
    private ?bool $isActive = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStreet(): ?Street
    {
        return $this->street;
    }

    public function setStreet(?Street $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getCivicNumber(): ?string
    {
        return $this->civicNumber;
    }

    public function setCivicNumber(?string $civicNumber): static
    {
        $this->civicNumber = $civicNumber;

        return $this;
    }

    public function getExponent(): ?string
    {
        return $this->exponent;
    }

    public function setExponent(?string $exponent): static
    {
        $this->exponent = $exponent;

        return $this;
    }

    public function getMetric(): ?string
    {
        return $this->metric;
    }

    public function setMetric(?string $metric): static
    {
        $this->metric = $metric;

        return $this;
    }

    public function getProgressiveNumber(): ?string
    {
        return $this->progressiveNumber;
    }

    public function setProgressiveNumber(string $progressiveNumber): static
    {
        $this->progressiveNumber = $progressiveNumber;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }
}
