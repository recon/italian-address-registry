<?php

namespace App\Entity;

use App\Repository\DataFileRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DataFileRepository::class)]
class DataFile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $filename = null;

    #[ORM\Column(length: 63)]
    private ?string $version = null;

    #[ORM\Column(length: 127)]
    private ?string $dataSetType = null;

    #[ORM\Column]
    private ?\DateTime $dateAcquired = null;

    #[ORM\Column]
    private ?bool $isImported = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $dateImported = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): static
    {
        $this->filename = $filename;

        return $this;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(string $version): static
    {
        $this->version = $version;

        return $this;
    }

    public function getDataSetType(): ?string
    {
        return $this->dataSetType;
    }

    public function setDataSetType(string $dataSetType): static
    {
        $this->dataSetType = $dataSetType;

        return $this;
    }

    public function getDateAcquired(): ?\DateTime
    {
        return $this->dateAcquired;
    }

    public function setDateAcquired(\DateTime $dateAcquired): static
    {
        $this->dateAcquired = $dateAcquired;

        return $this;
    }

    public function isImported(): ?bool
    {
        return $this->isImported;
    }

    public function setIsImported(bool $isImported): static
    {
        $this->isImported = $isImported;

        return $this;
    }

    public function getDateImported(): ?\DateTime
    {
        return $this->dateImported;
    }

    public function setDateImported(?\DateTime $dateImported): static
    {
        $this->dateImported = $dateImported;

        return $this;
    }
}
