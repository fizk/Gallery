<?php

namespace App\Exhibition\Model;

use App\Utils\HydrationInterface;
use DateTimeImmutable;

class ExhibitionHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new ExhibitionModel()): ExhibitionModel
    {
        return $object
            ->setId($data['id'])
            ->setTitleIs($data['title_is'])
            ->setTitleEn($data['title_en'])
            ->setDescriptionIs($data['description_is'])
            ->setDescriptionEn($data['description_en'])
            ->setStartDate(new DateTimeImmutable($data['start_date']))
            ->setEndDate(new DateTimeImmutable($data['end_date']))
            ->setCreatedAt(new DateTimeImmutable($data['created_at']))
            ->setUpdatedAt(new DateTimeImmutable($data['updated_at']))
            ->setArtists($data['artists'])
            ->setPosters($data['posters'])
            ->setGallery($data['gallery'])
        ;
    }    
}