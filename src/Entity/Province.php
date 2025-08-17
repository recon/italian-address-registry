<?php

namespace App\Entity;

use App\Repository\ProvinceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @OA\Schema(
 *      schema="Province",
 *      type="object",
 *      @OA\Property(property="id", type="integer"),
 *      @OA\Property(property="code", type="string"),
 *      @OA\Property(property="codeHistoric", type="string"),
 *      @OA\Property(property="name", type="string"),
 *      @OA\Property(property="friendlyName", type="string"),
 *      @OA\Property(property="type", type="integer"),
 *      @OA\Property(property="automotiveAcronym", type="string", minLength=2, maxLength=2),
 *      @OA\Property(property="isActive", type="boolean")
 *  )
 */
#[ORM\Entity(repositoryClass: ProvinceRepository::class)]
class Province
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['province:list'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'provinces')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Region $region = null;

    #[ORM\Column(length: 3)]
    #[Groups(['province:list'])]
    private ?string $code = null;

    #[ORM\Column(length: 3, nullable: true)]
    #[Groups(['province:list'])]
    private ?string $codeHistoric = null;

    #[ORM\Column(length: 127)]
    #[Groups(['province:list'])]
    private ?string $name = null;

    #[ORM\Column(length: 127)]
    #[Groups(['province:list'])]
    private ?string $friendlyName = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Groups(['province:list'])]
    private ?int $type = null;

    #[ORM\Column(length: 2)]
    #[Groups(['province:list'])]
    private ?string $automotiveAcronym = null;

    #[ORM\Column]
    #[Groups(['province:list'])]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, City>
     */
    #[ORM\OneToMany(targetEntity: City::class, mappedBy: 'province')]
    private Collection $cities;

    public function __construct()
    {
        $this->cities = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getCodeHistoric(): ?string
    {
        return $this->codeHistoric;
    }

    public function setCodeHistoric(?string $codeHistoric): static
    {
        $this->codeHistoric = $codeHistoric;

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

    public function getFriendlyName(): ?string
    {
        return $this->friendlyName;
    }

    public function setFriendlyName(string $friendlyName): static
    {
        $this->friendlyName = $friendlyName;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getAutomotiveAcronym(): ?string
    {
        return $this->automotiveAcronym;
    }

    public function setAutomotiveAcronym(string $automotiveAcronym): static
    {
        $this->automotiveAcronym = $automotiveAcronym;

        return $this;
    }

    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): static
    {
        $this->region = $region;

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
     * @return Collection<int, City>
     */
    public function getCities(): Collection
    {
        return $this->cities;
    }

    public function addCity(City $city): static
    {
        if (!$this->cities->contains($city)) {
            $this->cities->add($city);
            $city->setProvince($this);
        }

        return $this;
    }

    public function removeCity(City $city): static
    {
        if ($this->cities->removeElement($city)) {
            // set the owning side to null (unless already changed)
            if ($city->getProvince() === $this) {
                $city->setProvince(null);
            }
        }

        return $this;
    }
}
