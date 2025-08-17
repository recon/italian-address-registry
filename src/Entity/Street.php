<?php

namespace App\Entity;

use App\Repository\StreetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @OA\Schema(
 *      schema="Street",
 *      type="object",
 *      @OA\Property(property="id", type="integer"),
 *      @OA\Property(property="progressiveMumber", type="string"),
 *      @OA\Property(property="name", type="string"),
 *      @OA\Property(property="codeInCity", type="string"),
 *      @OA\Property(property="codeIstat", type="string"),
 *      @OA\Property(property="countEntrances", type="integer"),
 *      @OA\Property(property="isActive", type="boolean")
 *  )
 */
#[ORM\Entity(repositoryClass: StreetRepository::class)]
class Street
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['street:list'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'streets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?City $city = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['street:list'])]
    private ?StreetQualifier $qualifier = null;

    #[ORM\Column(length: 9)]
    #[Groups(['street:list'])]
    private ?string $progressiveNumber = null;

    #[ORM\Column(length: 127)]
    private ?string $nameFullyQualified = null;

    #[ORM\Column(length: 127)]
    #[Groups(['street:list'])]
    private ?string $name = null;

    #[ORM\Column(length: 127, nullable: true)]
    #[Groups(['street:list'])]
    private ?string $codeInCity = null;

    #[ORM\Column(length: 9)]
    #[Groups(['street:list'])]
    private ?string $codeIstat = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['street:list'])]
    private ?int $countEntrances = null;

    #[ORM\Column]
    #[Groups(['street:list'])]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, StreetNumber>
     */
    #[ORM\OneToMany(targetEntity: StreetNumber::class, mappedBy: 'street')]
    private Collection $streetNumbers;

    public function __construct()
    {
        $this->streetNumbers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCity(): ?City
    {
        return $this->city;
    }

    public function setCity(?City $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getQualifier(): ?StreetQualifier
    {
        return $this->qualifier;
    }

    public function setQualifier(?StreetQualifier $qualifier): static
    {
        $this->qualifier = $qualifier;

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

    public function getNameFullyQualified(): ?string
    {
        return $this->nameFullyQualified;
    }

    public function setNameFullyQualified(string $nameFullyQualified): static
    {
        $this->nameFullyQualified = $nameFullyQualified;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCodeInCity(): ?string
    {
        return $this->codeInCity;
    }

    public function setCodeInCity(?string $codeInCity): static
    {
        $this->codeInCity = $codeInCity;

        return $this;
    }

    public function getCodeIstat(): ?string
    {
        return $this->codeIstat;
    }

    public function setCodeIstat(string $codeIstat): static
    {
        $this->codeIstat = $codeIstat;

        return $this;
    }

    public function getCountEntrances(): ?int
    {
        return $this->countEntrances;
    }

    public function setCountEntrances(?int $countEntrances): static
    {
        $this->countEntrances = $countEntrances;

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

    /**
     * @return Collection<int, StreetNumber>
     */
    public function getStreetNumbers(): Collection
    {
        return $this->streetNumbers;
    }

    public function addStreetNumber(StreetNumber $streetNumber): static
    {
        if (!$this->streetNumbers->contains($streetNumber)) {
            $this->streetNumbers->add($streetNumber);
            $streetNumber->setStreet($this);
        }

        return $this;
    }

    public function removeStreetNumber(StreetNumber $streetNumber): static
    {
        if ($this->streetNumbers->removeElement($streetNumber)) {
            // set the owning side to null (unless already changed)
            if ($streetNumber->getStreet() === $this) {
                $streetNumber->setStreet(null);
            }
        }

        return $this;
    }
}
