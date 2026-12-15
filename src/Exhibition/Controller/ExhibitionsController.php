<?php

namespace App\Exhibition\Controller;

use App\Exhibition\{
    Service\ExhibitionService
};
use App\Utils\TemplateInterface;
use DateTimeImmutable;
use Laminas\Diactoros\{
    Response\HtmlResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ExhibitionsController implements RequestHandlerInterface
{
    private readonly ExhibitionService $exhibitionService;

    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function setExhibitionService(ExhibitionService $service): static
    {
        $this->exhibitionService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $queryParams = $request->getQueryParams();
        $date = array_key_exists('year', $queryParams)
            ? new DateTimeImmutable($queryParams['year']. '-01-01')
            : new DateTimeImmutable();
        
        $exhibitions = $this->exhibitionService
            ->fetchExhibitionsByYear($date);
        $exhibitionYears = $this->exhibitionService
            ->fetchExhibitionsYears();

        return new HtmlResponse(
            $this->template->render('exhibitions.html.twig', [
                'exhibitions' => $exhibitions, 
                'years' => $exhibitionYears
            ]), 200
        );
    }
}