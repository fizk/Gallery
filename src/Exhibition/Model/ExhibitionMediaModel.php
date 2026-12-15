<?php

namespace App\Exhibition\Model;

use App\Media\{
    Model\MediaRole,
    Model\MediaType
};
use JsonSerializable;
use Stringable;

class ExhibitionMediaModel implements JsonSerializable, Stringable
{
    private int $id;
    private int $exhibition_id;
    private string $name;
    private string $description_is;
    private string $description_en;
    private MediaType $type;
    private MediaRole $role;
    private int $order;

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'exhibition_id' => $this->exhibition_id,
            'name' => $this->name,
            'description_is' => $this->description_is,
            'description_en' => $this->description_en,
            'type' => $this->type->value,
            'role' => $this->role->value,
            'order' => $this->order,
        ];
    }

    public function __toString(): string
    {
        return "[$this->id] $this->name";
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

    public function getExhibitionId(): int
    {
        return $this->exhibition_id;
    }

    public function setExhibitionId(int $exhibition_id): static
    {
        $this->exhibition_id = $exhibition_id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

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

    public function getType(): MediaType
    {
        return $this->type;
    }

    public function setType(MediaType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getRole(): MediaRole
    {
        return $this->role;
    }

    public function setRole(MediaRole $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getOrder(): int
    {
        return $this->order;
    }

    public function setOrder(int $order): static
    {
        $this->order = $order;

        return $this;
    }
}