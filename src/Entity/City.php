<?php

namespace App\Entity;

use App\Repository\CityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @OA\Schema(
 *      schema="City",
 *      type="object",
 *      @OA\Property(property="id", type="integer"),
 *      @OA\Property(property="cadastralCode", type="string"),
 *      @OA\Property(property="name", type="string"),
 *      @OA\Property(property="nameUniversal", type="string"),
 *      @OA\Property(property="friendlyName", type="string"),
 *      @OA\Property(property="nameForeign", type="string"),
 *      @OA\Property(property="isProvinceCapital", type="boolean"),
 *      @OA\Property(property="isActive", type="boolean"),
 *      @OA\Property(property="istatProgressiveNumber", type="string"),
 *      @OA\Property(property="codeAlphanumeric", type="string"),
 *      @OA\Property(property="codeNumeric", type="string"),
 *      @OA\Property(property="codeNumeric20102016", type="string"),
 *      @OA\Property(property="codeNumeric20062009", type="string"),
 *      @OA\Property(property="codeNumeric19952005", type="string"),
 *      @OA\Property(property="nuts12021", type="string"),
 *      @OA\Property(property="nuts22021", type="string"),
 *      @OA\Property(property="nuts32021", type="string"),
 *      @OA\Property(property="nuts22024", type="string"),
 *      @OA\Property(property="nuts32024", type="string")
 *  )
 */
#[ORM\Entity(repositoryClass: CityRepository::class)]
#[ORM\Index(name: 'ix_city_cadastral_code', fields: ['cadastralCode'])]
#[ORM\Index(name: 'ix_city_cadastral_istat_progressive_number', fields: ['istatProgressiveNumber'])]
#[ORM\Index(name: 'ix_city_cadastral_istat_code_alphanumeric', fields: ['codeAlphanumeric'])]
class City
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['city:list'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'cities')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Province $province = null;

    #[ORM\Column(length: 3)]
    #[Groups(['city:list'])]
    private ?string $istatProgressiveNumber = null;

    #[ORM\Column(length: 6)]
    #[Groups(['city:list'])]
    private ?string $codeAlphanumeric = null;

    #[ORM\Column(length: 127)]
    #[Groups(['city:list'])]
    private ?string $nameUniversal = null;

    #[ORM\Column(length: 127)]
    #[Groups(['city:list'])]
    private ?string $nameForeign = null;

    #[ORM\Column(length: 127)]
    #[Groups(['city:list'])]
    private ?string $friendlyName = null;

    #[ORM\Column]
    #[Groups(['city:list'])]
    private ?bool $isProvinceCapital = null;

    #[ORM\Column(length: 6)]
    #[Groups(['city:list'])]
    private ?string $codeNumeric = null;

    #[ORM\Column(length: 6, nullable: true)]
    #[Groups(['city:list'])]
    private ?string $codeNumeric20102016 = null;

    #[ORM\Column(length: 6, nullable: true)]
    #[Groups(['city:list'])]
    private ?string $codeNumeric20062009 = null;

    #[ORM\Column(length: 6, nullable: true)]
    #[Groups(['city:list'])]
    private ?string $codeNumeric19952005 = null;

    #[ORM\Column(length: 4)]
    #[Groups(['city:list'])]
    private ?string $cadastralCode = null;

    #[ORM\Column(length: 4)]
    #[Groups(['city:list'])]
    private ?string $nuts12021 = null;

    #[ORM\Column(length: 4, nullable: true)]
    #[Groups(['city:list'])]
    private ?string $nuts22021 = null;

    #[ORM\Column(length: 5, nullable: true)]
    #[Groups(['city:list'])]
    private ?string $nuts32021 = null;

    #[ORM\Column(length: 5)]
    #[Groups(['city:list'])]
    private ?string $nuts12024 = null;

    #[ORM\Column(length: 5)]
    #[Groups(['city:list'])]
    private ?string $nuts22024 = null;

    #[ORM\Column(length: 5)]
    #[Groups(['city:list'])]
    private ?string $nuts32024 = null;

    #[ORM\Column]
    #[Groups(['city:list'])]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, Street>
     */
    #[ORM\OneToMany(targetEntity: Street::class, mappedBy: 'city')]
    #[Groups(['city:street:list'])]
    private Collection $streets;

    /**
     * @var Collection<int, ZipCode>
     */
    #[ORM\ManyToMany(targetEntity: ZipCode::class, inversedBy: 'cities')]
    #[Groups(['city:list'])]
    private Collection $zipCodes;

    public function __construct()
    {
        $this->streets = new ArrayCollection();
        $this->zipCodes = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIstatProgressiveNumber(): ?string
    {
        return $this->istatProgressiveNumber;
    }

    public function setIstatProgressiveNumber(string $istatProgressiveNumber): static
    {
        $this->istatProgressiveNumber = $istatProgressiveNumber;

        return $this;
    }

    public function getCodeAlphanumeric(): ?string
    {
        return $this->codeAlphanumeric;
    }

    public function setCodeAlphanumeric(string $codeAlphanumeric): static
    {
        $this->codeAlphanumeric = $codeAlphanumeric;

        return $this;
    }

    public function getNameUniversal(): ?string
    {
        return $this->nameUniversal;
    }

    public function setNameUniversal(string $nameUniversal): static
    {
        $this->nameUniversal = $nameUniversal;

        return $this;
    }

    public function getNameForeign(): ?string
    {
        return $this->nameForeign;
    }

    public function setNameForeign(string $nameForeign): static
    {
        $this->nameForeign = $nameForeign;

        return $this;
    }

    public function getFriendlyName(): ?string
    {
        return $this->friendlyName;
    }

    public function setFriendlyName(string $friendlyName): static
    {
        $this->friendlyName = $friendlyName;

        return $this;
    }

    public function isProvinceCapital(): ?bool
    {
        return $this->isProvinceCapital;
    }

    public function setIsProvinceCapital(bool $isProvinceCapital): static
    {
        $this->isProvinceCapital = $isProvinceCapital;

        return $this;
    }

    public function getCodeNumeric(): ?string
    {
        return $this->codeNumeric;
    }

    public function setCodeNumeric(string $codeNumeric): static
    {
        $this->codeNumeric = $codeNumeric;

        return $this;
    }

    public function getCodeNumeric20102016(): ?string
    {
        return $this->codeNumeric20102016;
    }

    public function setCodeNumeric20102016(?string $codeNumeric20102016): static
    {
        $this->codeNumeric20102016 = $codeNumeric20102016;

        return $this;
    }

    public function getCodeNumeric20062009(): ?string
    {
        return $this->codeNumeric20062009;
    }

    public function setCodeNumeric20062009(?string $codeNumeric20062009): static
    {
        $this->codeNumeric20062009 = $codeNumeric20062009;

        return $this;
    }

    public function getCodeNumeric19952005(): ?string
    {
        return $this->codeNumeric19952005;
    }

    public function setCodeNumeric19952005(?string $codeNumeric19952005): static
    {
        $this->codeNumeric19952005 = $codeNumeric19952005;

        return $this;
    }

    public function getCadastralCode(): ?string
    {
        return $this->cadastralCode;
    }

    public function setCadastralCode(string $cadastralCode): static
    {
        $this->cadastralCode = $cadastralCode;

        return $this;
    }

    public function getNuts12021(): ?string
    {
        return $this->nuts12021;
    }

    public function setNuts12021(string $nuts12021): static
    {
        $this->nuts12021 = $nuts12021;

        return $this;
    }

    public function getNuts22021(): ?string
    {
        return $this->nuts22021;
    }

    public function setNuts22021(?string $nuts22021): static
    {
        $this->nuts22021 = $nuts22021;

        return $this;
    }

    public function getNuts32021(): ?string
    {
        return $this->nuts32021;
    }

    public function setNuts32021(?string $nuts32021): static
    {
        $this->nuts32021 = $nuts32021;

        return $this;
    }

    public function getNuts12024(): ?string
    {
        return $this->nuts12024;
    }

    public function setNuts12024(string $nuts12024): static
    {
        $this->nuts12024 = $nuts12024;

        return $this;
    }

    public function getNuts22024(): ?string
    {
        return $this->nuts22024;
    }

    public function setNuts22024(string $nuts22024): static
    {
        $this->nuts22024 = $nuts22024;

        return $this;
    }

    public function getNuts32024(): ?string
    {
        return $this->nuts32024;
    }

    public function setNuts32024(string $nuts32024): static
    {
        $this->nuts32024 = $nuts32024;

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

    public function getProvince(): ?Province
    {
        return $this->province;
    }

    public function setProvince(?Province $province): static
    {
        $this->province = $province;

        return $this;
    }

    /**
     * @return Collection<int, Street>
     */
    public function getStreets(): Collection
    {
        return $this->streets;
    }

    public function addStreet(Street $street): static
    {
        if (!$this->streets->contains($street)) {
            $this->streets->add($street);
            $street->setCity($this);
        }

        return $this;
    }

    public function removeStreet(Street $street): static
    {
        if ($this->streets->removeElement($street)) {
            // set the owning side to null (unless already changed)
            if ($street->getCity() === $this) {
                $street->setCity(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ZipCode>
     */
    public function getZipCodes(): Collection
    {
        return $this->zipCodes;
    }

    public function addZipCode(ZipCode $zipCode): static
    {
        if (!$this->zipCodes->contains($zipCode)) {
            $this->zipCodes->add($zipCode);
        }

        return $this;
    }

    public function removeZipCode(ZipCode $zipCode): static
    {
        $this->zipCodes->removeElement($zipCode);

        return $this;
    }
}
