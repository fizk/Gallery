<?php

namespace App\Media\Controller;

use App\Media\{
    Service\LocalMediaService
};
use App\Media\Service\MediaServiceInterface;
use Laminas\Diactoros\{
    Response,
    Response\EmptyResponse,
    Response\JsonResponse,
    Stream
};
use Library\Controller\MethodControllerTrait;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ImageController implements RequestHandlerInterface
{
    use MethodControllerTrait;

    private readonly MediaServiceInterface $mediaService;

    public function setMediaService(MediaServiceInterface $service): static
    {
        $this->mediaService = $service;
        return $this;
    }

    public function get(ServerRequestInterface $request): ResponseInterface
    {
        error_clear_last();

        // Compute all attributes needed
        $width = $request->getAttribute('w');
        $height = $request->getAttribute('h');
        $path = $request->getUri()->getPath();
        $dirname = pathinfo($path)['dirname'];
        $filename = basename($path);
        $fileext = pathinfo($filename, PATHINFO_EXTENSION);

        // Fetch image as resource
        $resource = $this->mediaService->getMedia(
            $filename,
            is_numeric($width) ? (int)$width : null,
            is_numeric($height) ? (int)$height : null,
        );
        if (!$resource) return new EmptyResponse(404);

        // Cache image for Apache
        if (!is_dir("./www/$dirname")) {
            $canMakeDir = @mkdir("./www/$dirname", 0755, true);
            if ($canMakeDir === false) return new JsonResponse(error_get_last(), 400);
            error_clear_last();
        }

        if (!is_writable("./www/$dirname")) return new JsonResponse('Can not write to directory', 400);

        $canMakeFile = @file_put_contents("./www/$dirname/$filename", $resource);
        if($canMakeFile === false) return new JsonResponse(error_get_last(), 400);
        error_clear_last();


        // Return raw binary as Stream
        return new Response(new Stream($resource), 200, [
            'Content-Type'        => $this->extensionToMediaType($fileext),
            'Content-Length'      => (string) fstat($resource)['size'],
        ]);
    }

    private function extensionToMediaType(string $ext): string
    {
        return match (strtolower($ext)) {
            'gif'  => 'image/gif',
            'jpg', 'jpeg' => 'image/jpeg',
            'pdf'  => 'application/pdf',
            'png'  => 'image/png',
            'svg'  => 'image/svg+xml',
            'txt'  => 'text/plain',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };
    }
}