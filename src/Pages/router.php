<?php

namespace App\Pages;

use App\Pages\{
    Controller\AboutController,
    Controller\IndexController
};

return [
    __NAMESPACE__ => [
        '/^\/$/i' => IndexController::class,
        '/^\/about$/i' => AboutController::class,
    ],
];