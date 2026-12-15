<?php

namespace App\Shop;

use App\Shop\{
    Controller\ShopController,
    Controller\ShopItemController,
    Service\ShopService
};
use App\Utils\TemplateInterface;
use PDO;
use Psr\Container\ContainerInterface;


return [
    __NAMESPACE__ => [
        
        ShopController::class => function (ContainerInterface $container) {
            return new ShopController($container->get(TemplateInterface::class))
                ->setShopService($container->get(ShopService::class));
        },
        ShopItemController::class => function (ContainerInterface $container) {
            return new ShopItemController($container->get(TemplateInterface::class))
                ->setShopService($container->get(ShopService::class));
        },
        
        ShopService::class => function (ContainerInterface $container) {
            return new ShopService($container->get(PDO::class));
        },
    ],
];