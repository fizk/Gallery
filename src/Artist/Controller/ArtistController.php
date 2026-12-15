<?php

namespace App\Artist\Controller;

use App\Artist\{
    Service\ArtistService
};
use App\Exhibition\{
    Service\ExhibitionService
};
use App\Shop\{
    Service\ShopService
};
use App\Utils\TemplateInterface;
use Laminas\Diactoros\Response\HtmlResponse;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class ArtistController implements RequestHandlerInterface
{
    private readonly ArtistService $artistService;
    private readonly ExhibitionService $exhibitionService;
    private readonly ShopService $shopService;

    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function setArtistService(ArtistService $service): static
    {
        $this->artistService = $service;
        return $this;
    }
    
    public function setExhibitionService(ExhibitionService $service): static
    {
        $this->exhibitionService = $service;
        return $this;
    }

    public function setShopService(ShopService $service): static
    {
        $this->shopService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $artist = $this->artistService
            ->getArtist($request->getAttribute('id'));
        $exhibitions = $this->exhibitionService
            ->fetchExhibitionsByArtist($request->getAttribute('id'));
        $shop = $this->shopService
            ->fetchShopByArtist($request->getAttribute('id'));

        return $artist
            ? new HtmlResponse(
                $this->template->render('artist.html.twig', [
                    'artist' => $artist, 
                    'exhibitions' => $exhibitions, 
                    'shop' => $shop
                ]), 200
            )
            : new HtmlResponse(
                $this->template->render('404.html.twig'), 
                404
            ) ;
    }
}