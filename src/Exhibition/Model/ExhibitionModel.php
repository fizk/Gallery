<?php

namespace App\Exhibition\Model;

use DateTimeImmutable;
use JsonSerializable;
use Stringable;

class ExhibitionModel implements JsonSerializable, Stringable
{
    private int $id;
    private string $title_is;
    private string $title_en;
    private string $description_is;
    private string $description_en;
    private DateTimeImmutable $start_date;
    private DateTimeImmutable $end_date;
    private DateTimeImmutable $created_at;
    private DateTimeImmutable $updated_at;
    private array $artists = [];
    private array $gallery = [];
    private array $posters = [];

    public function jsonSerialize(): mixed
    {
        return [ 
            'id' => $this->id,
            'title_is' => $this->title_is,
            'title_en' => $this->title_en,
            'description_is' => $this->description_is,
            'description_en' => $this->description_en,
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'artists' => $this->artists,
            'gallery' => $this->gallery,
            'posters' => $this->posters,
        ];
    }

    public function __toString(): string
    {
        return "[$this->id] $this->title_is | $this->title_en";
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

    public function getTitleIs(): string
    {
        return $this->title_is;
    }

    public function setTitleIs(string $title_is): static
    {
        $this->title_is = $title_is;

        return $this;
    }

    public function getTitleEn(): string
    {
        return $this->title_en;
    }

    public function setTitleEn(string $title_en): static
    {
        $this->title_en = $title_en;

        return $this;
    }

    public function getDescriptionIs(): string
    {
        return $this->description_is;
    }

    public function setDescriptionIs(string $description_is): static
    {
        $this->description_is = $description_is;

        return $this;
    }

    public function getDescriptionEn(): string
    {
        return $this->description_en;
    }

    public function setDescriptionEn(string $description_en): static
    {
        $this->description_en = $description_en;

        return $this;
    }

    public function getStartDate(): DateTimeImmutable
    {
        return $this->start_date;
    }

    public function setStartDate(DateTimeImmutable $start_date): static
    {
        $this->start_date = $start_date;

        return $this;
    }

    public function getEndDate(): DateTimeImmutable
    {
        return $this->end_date;
    }

    public function setEndDate(DateTimeImmutable $end_date): static
    {
        $this->end_date = $end_date;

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

    public function getArtists(): array
    {
        return $this->artists;
    }

    public function setArtists(array $artists): static
    {
        $this->artists = $artists;

        return $this;
    }

    public function getGallery(): array
    {
        return $this->gallery;
    }

    public function setGallery(array $gallery): self
    {
        $this->gallery = $gallery;

        return $this;
    }

    public function getPosters(): array
    {
        return $this->posters;
    }

    public function setPosters(array $posters): self
    {
        $this->posters = $posters;

        return $this;
    }
}