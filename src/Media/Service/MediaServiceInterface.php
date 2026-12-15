<?php

namespace App\Media\Service;

interface MediaServiceInterface
{
    public function getMedia(string $name, ?int $width, ?int $height): mixed;

    public function save(mixed $resource, string $name): ?string;
}
