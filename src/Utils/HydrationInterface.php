<?php

namespace App\Utils;

interface HydrationInterface
{
    public function hydrate(array $data, object $object);
}