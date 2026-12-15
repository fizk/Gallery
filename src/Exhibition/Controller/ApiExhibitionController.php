<?php

namespace App\Exhibition\Controller;

use App\Exhibition\{
    Service\ExhibitionService
};
use Laminas\Diactoros\{
    Response\EmptyResponse,
    Response\JsonResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ApiExhibitionController implements RequestHandlerInterface
{
    private readonly ExhibitionService $exhibitionService;

    public function setExhibitionService(ExhibitionService $service): static
    {
        $this->exhibitionService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $exhibition = $this->exhibitionService
            ->getExhibition($request->getAttribute('id'));

        return $exhibition 
            ? new JsonResponse( $exhibition, 200)
            : new EmptyResponse(404);
    }
}