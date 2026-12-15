<?php

namespace App\User\Controller;

use App\Utils\TemplateInterface;
use App\User\Service\UserService;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\RedirectResponse;
use Library\Controller\MethodControllerTrait;
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class LoginController implements RequestHandlerInterface
{
    use MethodControllerTrait;

    private UserService $userService;

    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function get(ServerRequestInterface $request): ResponseInterface
    {
        return new HtmlResponse($this->template->render('login.html.twig'), 200);
    }

    public function post(ServerRequestInterface $request): ResponseInterface
    {
        $body = $request->getParsedBody();
        $user = $this->userService->getUserByCredentials(
            $body['email'],
            $body['password'],
        );
        if (!$user) {
            return new HtmlResponse($this->template->render('login.html.twig', ['error' => true]), 400);
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        session_regenerate_id(true);

        $_SESSION['user'] = $user->jsonSerialize();

        return new RedirectResponse('/');
    }

    public function setUserService(UserService $service): static
    {
        $this->userService = $service;

        return $this;
    }
}