<?php

namespace App\Artist\Controller;

use App\Artist\Service\ArtistService;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ApiArtistsController implements RequestHandlerInterface
{
    private readonly ArtistService $artistService;

    public function setArtistService(ArtistService $service): static
    {
        $this->artistService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new JsonResponse(
            $this->artistService->fetchArtists(), 
            200
        );
    }
}