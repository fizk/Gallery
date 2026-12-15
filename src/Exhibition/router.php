<?php

namespace App\Exhibition;

use App\Exhibition\{
    Controller\ApiExhibitionController,
    Controller\ApiExhibitionsController,
    Controller\ExhibitionController,
    Controller\ExhibitionsController
};

return [
    __NAMESPACE__ => [
        '/^\/shows\/(?<id>[0-9]+)$/i' => ExhibitionController::class,
        '/^\/shows$/i' => ExhibitionsController::class,
        '/^\/api\/exhibitions\/(?<id>[0-9]+)$/i' => ApiExhibitionController::class,
        '/^\/api\/exhibitions$/i' => ApiExhibitionsController::class,
    ],
];