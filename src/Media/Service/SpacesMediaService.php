<?php

namespace App\Media\Service;

use Aws\S3\S3Client;
use Intervention\Image\{
    ImageManager,
    Drivers\Imagick\Driver
};
use Throwable;

class SpacesMediaService implements MediaServiceInterface
{
    public function __construct(private readonly S3Client $client, private readonly string $buckername)
    {    
    }

    public function getMedia(string $name, ?int $width, ?int $height): mixed
    {
        try {
            $result = $this->client->getObject([
                'Bucket' => $this->buckername,
                'Key'    => $name,
            ]);
    
            $resource = $result['Body']->detach();
    
            $manager = new ImageManager(new Driver());
            $image = $manager->decodeStream($resource);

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
        $filename = uniqid() . $clean;

        // Ensure the stream pointer is at the 
        // beginning if it was previously written to
        rewind($resource);

        try {
            $this->client->putObject([
                'Bucket' => $this->buckername,
                'Key'    => $filename,
                'Body'   => $resource,
            ]);
        } catch (Throwable $exception) {
            if (is_resource($resource)) fclose($resource);
            return null;
        }

        return $filename;
    }
}
