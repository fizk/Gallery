<?php

namespace App\Exhibition;

use App\Exhibition\{
    Controller\ApiExhibitionController,
    Controller\ApiExhibitionsController,
    Controller\ExhibitionController,
    Controller\ExhibitionsController,
    Service\ExhibitionService
};
use App\Utils\TemplateInterface;
use PDO;
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [
        
        ExhibitionController::class => function (ContainerInterface $container) {
            return new ExhibitionController($container->get(TemplateInterface::class))
                ->setExhibitionService($container->get(ExhibitionService::class))
            ;
        },
        ExhibitionsController::class => function (ContainerInterface $container) {
            return new ExhibitionsController($container->get(TemplateInterface::class))
                ->setExhibitionService($container->get(ExhibitionService::class))
            ;
        },
        ApiExhibitionController::class => function (ContainerInterface $container) {
            return new ApiExhibitionController()
                ->setExhibitionService($container->get(ExhibitionService::class))
            ;
        },
        ApiExhibitionsController::class => function (ContainerInterface $container) {
            return new ApiExhibitionsController()
                ->setExhibitionService($container->get(ExhibitionService::class))
            ;
        },
        ExhibitionService::class => function (ContainerInterface $container) {
            return new ExhibitionService($container->get(PDO::class));
        },
    ],
];