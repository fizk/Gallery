<?php

namespace App\Artist\Controller;

use App\Artist\Service\ArtistService;
use Laminas\Diactoros\Response\{
    EmptyResponse,
    JsonResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ApiArtistController implements RequestHandlerInterface
{
    private readonly ArtistService $artistService;

    public function setArtistService(ArtistService $service): static
    {
        $this->artistService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $artis = $this->artistService
            ->getArtist($request->getAttribute('id'));

        return $artis 
            ? new JsonResponse($artis, 200)
            : new EmptyResponse(404);
    }
}