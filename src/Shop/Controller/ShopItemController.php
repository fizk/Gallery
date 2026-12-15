<?php

namespace App\Shop\Controller;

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

class ShopItemController implements RequestHandlerInterface
{
    private readonly ShopService $shopService;

    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function setShopService(ShopService $service): static
    {
        $this->shopService = $service;
        return $this;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $shop = $this->shopService
            ->getShop($request->getAttribute('id'));

        return new HtmlResponse(
            $this->template->render('shop-item.html.twig', ['shop' => $shop]), 
            200
        );
    }
}