<?php

namespace App;

use App\Utils\TemplateInterface;
use PDO;
use Psr\Container\ContainerInterface;
use Twig\{
    Environment, 
    TwigFunction,
    TwigFilter
};

return [
    ...require './src/Artist/service.php',
    ...require './src/Exhibition/service.php',
    ...require './src/Media/service.php',
    ...require './src/Pages/service.php',
    ...require './src/Shop/service.php',
    ...require './src/User/service.php',

    __NAMESPACE__ => [
        PDO::class => function (ContainerInterface $container) 
        {
            $host = getenv('DATABASE_HOST');
            $port = getenv('DATABASE_PORT');
            $db   = getenv('DATABASE_NAME');
            $user = getenv('DATABASE_USER');
            $pass = getenv('DATABASE_PASSWORD');

            $dsn = "pgsql:host=$host;port=$port;dbname=$db";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return associative arrays
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Use native prepared statements
            ];

            return new PDO($dsn, $user, $pass, $options);
        },
        TemplateInterface::class => function (ContainerInterface $container) {
            $loader = new \Twig\Loader\FilesystemLoader( __DIR__ . '/../templates');
            $twig = new \Twig\Environment($loader, [
                'cache' => getenv('ENV') === 'development' 
                    ? false
                    : __DIR__ . '/../.cache',
                'debug' => getenv('ENV') === 'development' 
                    ? true
                    : false
            ]);
            if (getenv('ENV') === 'development' ) $twig->addExtension(new \Twig\Extension\DebugExtension());
            
            $twig->addFilter(new \Twig\TwigFilter('media_style', function (string $url, ?string $arg) {
                $style = match($arg) {
                    'thumbnail' => '100x-',
                    default => ''
                };
                return "/media/$style/$url";
            }));

            
            if (session_status() === PHP_SESSION_NONE) session_start();
            $twig->addGlobal('session', $_SESSION);
            
            return new class ($twig) implements TemplateInterface {
                public function __construct(private readonly Environment $env)
                {
                }

                public function render(string $name, mixed $context = []): string
                {
                    return $this->env->render($name, (array) $context);
                }
            };
        }
    ]
];