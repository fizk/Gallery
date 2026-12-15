<?php

namespace App\Artist;

use App\Artist\{
    Controller\ApiArtistController,
    Controller\ApiArtistsController,
    Controller\ArtistController,
    Controller\ArtistsController,
    Service\ArtistService
};
use App\Exhibition\{
    Service\ExhibitionService
};
use App\Shop\{
    Service\ShopService
};
use App\Utils\TemplateInterface;
use PDO;
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [

        ArtistController::class => function (ContainerInterface $container) {
            return new ArtistController($container->get(TemplateInterface::class))
                ->setArtistService($container->get(ArtistService::class))
                ->setExhibitionService($container->get(ExhibitionService::class))
                ->setShopService($container->get(ShopService::class))
            ;
        },
        ArtistsController::class => function (ContainerInterface $container) {
            return new ArtistsController($container->get(TemplateInterface::class))
                ->setArtistService($container->get(ArtistService::class))
            ;
        },
        

        ArtistService::class => function (ContainerInterface $container) {
            return new ArtistService($container->get(PDO::class));
        },
        
        ApiArtistsController::class => function (ContainerInterface $container) {
            return new ApiArtistsController()
                ->setArtistService($container->get(ArtistService::class))
            ;
        },
        ApiArtistController::class => function (ContainerInterface $container) {
            return new ApiArtistController()
                ->setArtistService($container->get(ArtistService::class))
            ;
        },
    ],
];