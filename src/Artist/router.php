<?php

namespace App\Artist;

use App\Artist\{
    Controller\ApiArtistController,
    Controller\ApiArtistsController,
    Controller\ArtistController,
    Controller\ArtistsController
};

return [
    __NAMESPACE__ => [
        '/^\/artists\/(?<id>[0-9]+)$/i' => ArtistController::class,
        '/^\/artists$/i' => ArtistsController::class,
        '/^\/api\/artists\/(?<id>[0-9]+)$/i' => ApiArtistController::class,
        '/^\/api\/artists$/i' => ApiArtistsController::class,
    ],
];