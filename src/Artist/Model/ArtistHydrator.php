<?php

namespace App\Artist\Model;

use App\Utils\HydrationInterface;
use DateTimeImmutable;

class ArtistHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new ArtistModel()): ArtistModel
    {
        return $object
            ->setId($data['id'])
            ->setFullName($data['full_name'])
            ->setBiographyIs($data['biography_is'])
            ->setBiographyEn($data['biography_en'])
            ->setCreatedAt(new DateTimeImmutable($data['created_at']))
            ->setUpdatedAt(new DateTimeImmutable($data['updated_at']))
        ;
    }    
}