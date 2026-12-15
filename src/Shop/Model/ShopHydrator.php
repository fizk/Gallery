<?php

namespace App\Shop\Model;

use App\Utils\HydrationInterface;
use DateTimeImmutable;

class ShopHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new ShopModel()): ShopModel
    {
        return $object
            ->setId($data['id'])
            ->setTitleIs($data['title_is'])
            ->setTitleEn($data['title_en'])
            ->setDescriptionIs($data['description_is'])
            ->setDescriptionEn($data['description_en'])
            ->setActive($data['active'])
            ->setCreatedAt(new DateTimeImmutable($data['created_at']))
            ->setUpdatedAt(new DateTimeImmutable($data['updated_at']))
            ->setArtists($data['artists'])
            ->setPosters($data['posters'])
            ->setGallery($data['gallery'])
        ;
    }    
}