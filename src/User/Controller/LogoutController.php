<?php

namespace App\User\Controller;

use Laminas\Diactoros\Response\RedirectResponse;
use Library\Controller\MethodControllerTrait;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class LogoutController implements RequestHandlerInterface
{
    use MethodControllerTrait;

    public function get(ServerRequestInterface $request): ResponseInterface
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();

        return new RedirectResponse('/', 302);
    }
}