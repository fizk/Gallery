<?php

namespace App\User;

use App\User\Controller\LoginController;
use App\User\Controller\LogoutController;

return [
    __NAMESPACE__ => [
        '/^\/login$/i' => LoginController::class,
        '/^\/logout$/i' => LogoutController::class,
    ],
];