<?php

namespace App\Entity;

use App\Repository\StreetQualifierRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @OA\Schema(
 *      schema="StreetQualifier",
 *      type="object",
 *      @OA\Property(property="id", type="integer"),
 *      @OA\Property(property="name", type="string"),
 *      @OA\Property(property="isActive", type="boolean")
 *  )
 */
#[ORM\Entity(repositoryClass: StreetQualifierRepository::class)]
class StreetQualifier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['streetqualifier:list'])]
    private ?int $id = null;

    #[ORM\Column(length: 63)]
    #[Groups(['streetqualifier:list'])]
    private ?string $name = null;

    #[ORM\Column]
    #[Groups(['streetqualifier:list'])]
    private ?bool $isActive = null;

    public function getId(): ?int
    {
        return $this->id;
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
