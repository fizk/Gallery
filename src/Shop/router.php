<?php

namespace App\Shop;

use App\Shop\{
    Controller\ShopController,
    Controller\ShopItemController
};

return [
    __NAMESPACE__ => [
        '/^\/shop\/(?<id>[0-9]+)$/i' => ShopItemController::class,
        '/^\/shop$/i' => ShopController::class,
    ],
];