<?php

namespace App\Media\Service;

use Intervention\Image\{
    ImageManager,
    Drivers\Imagick\Driver
};
use Throwable;

class LocalMediaService implements MediaServiceInterface
{
    public function getMedia(string $name, ?int $width, ?int $height): mixed
    {
        try {
            $image = ImageManager::usingDriver(Driver::class)
                ->decode("./.resource/$name");

            if ($width && $height) $image->resize($width, $height);
            else if ($width && !$height) $image->scale(width: $width);
            else if (!$width && $height) $image->scale(height: $height);

            return $image->encode()->toStream();
        } catch (Throwable $e) {
            return null;
        }
    }

    public function save(mixed $resource, string $name): ?string
    {
        $clean = preg_replace('/[^\x20-\x7E]/', '', $name);
        $clean = preg_replace('/\s+/', '', $clean);
        $filename = rand(100,999).$clean;
        $destination = './.resource/' . $filename;

        // Ensure the stream pointer is at the beginning if it was previously written to
        rewind($resource);

        if(!file_put_contents($destination, $resource)) {
            fclose($resource);
            return null;
        }

        fclose($resource);
        
        return $filename;
    }
}
