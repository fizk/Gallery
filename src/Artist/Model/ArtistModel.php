<?php

namespace App\Artist\Model;

use DateTimeImmutable;
use JsonSerializable;
use Stringable;

class ArtistModel implements JsonSerializable, Stringable
{
    private int $id;
    private string $full_name;
    private string $biography_is;
    private string $biography_en;
    private DateTimeImmutable $created_at;
    private DateTimeImmutable $updated_at;

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'biography_is' => $this->biography_is,
            'biography_en' => $this->biography_en,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function __toString(): string
    {
        return "[$this->id] $this->full_name";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getFullName(): string
    {
        return $this->full_name;
    }

    public function setFullName(string $full_name): static
    {
        $this->full_name = $full_name;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function getBiographyIs(): string
    {
        return $this->biography_is;
    }

    public function setBiographyIs(string $biography_is): static
    {
        $this->biography_is = $biography_is;

        return $this;
    }

    public function getBiographyEn(): string
    {
        return $this->biography_en;
    }

    public function setBiographyEn(string $biography_en): static
    {
        $this->biography_en = $biography_en;

        return $this;
    }
}