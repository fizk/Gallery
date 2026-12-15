<?php

namespace App\User\Model;

use App\Utils\HydrationInterface;
use App\User\Model\UserModel;
use DateTimeImmutable;

class UserHydrator implements HydrationInterface
{
    public function hydrate(array $data, ?object $object = new UserModel()): UserModel
    {
        return $object
            ->setId($data['id'])
            ->setFullName($data['full_name'])
            ->setEmail($data['email'])
            ->setActive($data['active'])
            ->setCreatedAt(new DateTimeImmutable($data['created_at']))
            ->setUpdatedAt(new DateTimeImmutable($data['updated_at']))
        ;
    }    
}