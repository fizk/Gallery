<?php

namespace App\Pages\Controller;

use App\Utils\TemplateInterface;
use Laminas\Diactoros\{
    Response\HtmlResponse
};
use Psr\Http\{
    Message\ResponseInterface,
    Message\ServerRequestInterface,
    Server\RequestHandlerInterface
};

class AboutController implements RequestHandlerInterface
{
    public function __construct(private readonly TemplateInterface $template)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new HtmlResponse(
            $this->template->render('about.html.twig'), 
            200
        );
    }
}