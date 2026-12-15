<?php

namespace App\Media;

use App\Media\{
    Controller\ImageController,
    Controller\ImagesController,
    Service\LocalMediaService,
    Service\MediaServiceInterface
};
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [
        ImageController::class => function (ContainerInterface $container) {
            return new ImageController()
                ->setMediaService($container->get(MediaServiceInterface::class))
            ;
        },
        ImagesController::class => function (ContainerInterface $container) {
            return new ImagesController()
                ->setMediaService($container->get(MediaServiceInterface::class))
            ;
        },
        MediaServiceInterface::class => function (ContainerInterface $container) {
            return new LocalMediaService();
        }
    ],
];