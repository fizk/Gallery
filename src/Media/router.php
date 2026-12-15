<?php

namespace App\Media;

use App\Media\{
    Controller\ImageController,
    Controller\ImagesController
};

return [
    __NAMESPACE__ => [
        '/^\/images$/i' => ImagesController::class,
        '/^\/media\/(?<w>([0-9]+|-))x(?<h>([0-9]+|-))\/(?<name>.*)\.(?<ext>(jpg|jpeg|png|webp|gif))+$/i' => ImageController::class,
    ],
];