<?php

namespace App\Exhibition\Controller;

use App\Exhibition\{
    Service\ExhibitionService
};
use Laminas\Diactoros\{
    Response\JsonResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ApiExhibitionsController implements RequestHandlerInterface
{
    private readonly ExhibitionService $exhibitionService;

    public function setExhibitionService(ExhibitionService $service): static
    {
        $this->exhibitionService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new JsonResponse(
            $this->exhibitionService->fetchExhibitions(), 
            200
        );
    }
}