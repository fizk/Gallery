<?php

namespace App\Shop\Model;

use App\Utils\HydrationInterface;
use App\Media\{
    Model\MediaRole,
    Model\MediaType
};

class ShopMediaHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new ShopMediaModel()): ShopMediaModel
    {
        return $object
            ->setId($data['id'])
            ->setShopId($data['shop_id'])
            ->setName($data['name'])
            ->setDescriptionIs($data['description_is'])
            ->setDescriptionEn($data['description_en'])
            ->setType(MediaType::from($data['type']))
            ->setRole(MediaRole::from($data['role']))
            ->setOrder($data['order'])
        ;
    }    
}