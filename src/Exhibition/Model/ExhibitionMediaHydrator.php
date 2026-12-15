<?php

namespace App\Exhibition\Model;

use App\Utils\HydrationInterface;
use App\Media\{
    Model\MediaRole,
    Model\MediaType
};

class ExhibitionMediaHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new ExhibitionMediaModel()): ExhibitionMediaModel
    {
        return $object
            ->setId($data['id'])
            ->setExhibitionId($data['exhibition_id'])
            ->setName($data['name'])
            ->setDescriptionIs($data['description_is'])
            ->setDescriptionEn($data['description_en'])
            ->setType(MediaType::from($data['type']) )
            ->setRole(MediaRole::from($data['role']))
            ->setOrder($data['id'])
        ;
    }    
}