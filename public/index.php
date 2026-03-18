<?php

use GuzzleHttp\Psr7\ServerRequest;
use Coleo\Middleware\MiddlewareDispatcherInterface;
use Coleo\Router\RouterInterface;
use Coleo\Core\Runner;

require_once __DIR__ . '/../vendor/autoload.php';

$builder = new DI\ContainerBuilder();
$builder->addDefinitions(__DIR__ . "/../app/config.php");
$di = $builder->build();

Runner::create(
    dispatcher: $di->get(MiddlewareDispatcherInterface::class),
    router: $di->get(RouterInterface::class)   
)->run(ServerRequest::fromGlobals());