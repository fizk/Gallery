<?php

namespace App\Artist\Controller;

use App\Artist\{
    Service\ArtistService
};
use App\Utils\TemplateInterface;
use Laminas\Diactoros\Response\HtmlResponse;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ArtistsController implements RequestHandlerInterface
{
    private readonly ArtistService $artistService;

    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function setArtistService(ArtistService $service): static
    {
        $this->artistService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $artists = $this->artistService
            ->fetchArtists();

        return new HtmlResponse(
            $this->template->render('artists.html.twig', [
                'artists' => $artists
            ]), 200
        );
    }
}