<?php

namespace App\User;

use App\Utils\TemplateInterface;
use App\User\Controller\LoginController;
use App\User\Controller\LogoutController;
use App\User\Service\UserService;
use PDO;
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [
        LoginController::class => function (ContainerInterface $container) {
            return new LoginController($container->get(TemplateInterface::class))
                ->setUserService($container->get(UserService::class))
            ;
        },
        LogoutController::class => function (ContainerInterface $container) {
            return new LogoutController();
        },

        UserService::class => function (ContainerInterface $container) {
            return new UserService($container->get(PDO::class));
        }

    ],
];