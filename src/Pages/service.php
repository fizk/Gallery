<?php

namespace App\Pages;

use App\Pages\{
    Controller\AboutController,
    Controller\IndexController
};
use App\Utils\TemplateInterface;
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [
        IndexController::class => function (ContainerInterface $container) {
            return new IndexController(
                $container->get(TemplateInterface::class)
            );
        },
        AboutController::class => function (ContainerInterface $container) {
            return new AboutController(
                $container->get(TemplateInterface::class)
            );
        },  
    ],
];