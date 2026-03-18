<?php

use Coleo\Form\Checker\CheckerFactoryInterface;
use Coleo\Form\Checker\RespectCheckerFactory;
use Coleo\Form\Filter\FilterFactoryInterface;
use Coleo\Form\Filter\LaminasFilterFactory;
use Coleo\Form\FormFactoryInterface;
use Coleo\Form\HtmlFormFactory;
use Coleo\Middleware\MiddlewareDispatcher;
use Coleo\Middleware\MiddlewareDispatcherInterface;
use Coleo\Middleware\MiddlewareFactory;
use Coleo\Middleware\MiddlewareFactoryInterface;
use Coleo\Model\ModelFactory;
use Coleo\Model\ModelFactoryInterface;
use Coleo\RequestHandler\RequestHandlerFactory;
use Coleo\RequestHandler\RequestHandlerFactoryInterface;
use Coleo\Router\RegexPathMatcher;
use Coleo\Router\Route;
use Coleo\Router\Router;
use Coleo\Router\RouterInterface;
use Coleo\View\TwigViewer;
use Coleo\View\ViewerInterface;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Psr\Container\ContainerInterface;

return [
    RequestHandlerFactoryInterface::class => function(ContainerInterface $ci) {
        return new RequestHandlerFactory("ColeoAppTest\\Handler", $ci);
    },
    MiddlewareDispatcherInterface::class => function() {
        return new MiddlewareDispatcher();
    },
    MiddlewareFactoryInterface::class => function() {
        return new MiddlewareFactory("ColeoAppTest\\Middleware");
    },
    ViewerInterface::class => function() {
        $viewer = new TwigViewer(
            __DIR__ . '/templates/',
            ['cache' => false]
        );

        return $viewer;
    },
    FormFactoryInterface::class => function() {
        return new HtmlFormFactory(new LaminasFilterFactory, new RespectCheckerFactory);
    },
    FilterFactoryInterface::class => LaminasFilterFactory::class,
    CheckerFactoryInterface::class => RespectCheckerFactory::class,
    ModelFactoryInterface::class => function(ContainerInterface $co) {
        return new ModelFactory($co->get(Connection::class), "ColeoAppTest\\Model\\");
    },
    Connection::class => function() {
        $connSettings = [
            'dbname' => 'db',
            'user' => 'postgres',
            'password' => 'password',
            'host' => 'postgres',
            'port' => '5432',
            'driver' => 'pdo_pgsql'
        ];

        return DriverManager::getConnection($connSettings);
    },
    RouterInterface::class => function(ContainerInterface $co) {
        
        $handlerFactory = $co->get(RequestHandlerFactoryInterface::class);
        $middlewareFactory = $co->get(MiddlewareFactoryInterface::class);


        $router = new Router(
            new RegexPathMatcher, 
            Route::create()->
                withAllowedMethods("*")->
                withHandler($handlerFactory->
                create('pageNotFound'))
        );

        $routes = include __DIR__ . '/routes.php';
        $defaults = [
            'methods' => '*',
            'middlewares' => []
        ];
        foreach ($routes as $pattern => $routeData) {
            $routeData = array_merge_recursive($defaults, $routeData);
            
            $route = Route::create()->
                    withAllowedMethods($routeData["methods"])->
                    withPattern($pattern)->
                    withHandler($handlerFactory->create($routeData["handler"]));

            foreach ($routeData['middlewares'] as $middleware) {
                $route->addMiddleware($middlewareFactory->create($middleware));
            }

            $router->addRoute($route);
        }

        return $router;
    }
];