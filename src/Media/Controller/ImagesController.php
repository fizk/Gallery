<?php

namespace App\Media\Controller;

use App\Media\{
    Service\LocalMediaService
};
use App\Media\Service\MediaServiceInterface;
use Laminas\Diactoros\{
    Response\EmptyResponse
};
use Library\Controller\MethodControllerTrait;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ImagesController implements RequestHandlerInterface
{
    use MethodControllerTrait;

    private readonly MediaServiceInterface $mediaService;

    public function setMediaService(MediaServiceInterface $service): static
    {
        $this->mediaService = $service;
        return $this;
    }

    public function post(ServerRequestInterface $request): ResponseInterface
    {
        $uploadedFiles = $request->getUploadedFiles();
        /** @var \Laminas\Diactoros\UploadedFile */
        $file = $uploadedFiles['image'];

        $fileName = $file->getClientFilename();
        $fileType = $file->getClientMediaType();

        $stream = $file->getStream();
        $resource = $stream->detach();

        $name = $this->mediaService->save($resource, $fileName);

        return $name 
            ? new EmptyResponse(200, ['location' => $name]) 
            : new EmptyResponse(400);
    }
}