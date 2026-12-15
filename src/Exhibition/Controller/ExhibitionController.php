<?php

namespace App\Exhibition\Controller;

use App\Exhibition\{
    Service\ExhibitionService
};
use App\Utils\TemplateInterface;
use Laminas\Diactoros\{
    Response\HtmlResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ExhibitionController implements RequestHandlerInterface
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
        $exhibition = $this->exhibitionService
            ->getExhibition($request->getAttribute('id'));

        return $exhibition
            ? new HtmlResponse(
                $this->template->render('exhibition.html.twig', [
                    'exhibition' => $exhibition
                ]), 200
            )
            : new HtmlResponse(
                $this->template->render('404.html.twig'), 
                404
            ) ;
    }
}