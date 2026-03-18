<?php

namespace Quizz\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Coleo\RequestHandler\AbstractRequestHandler;
use Coleo\View\ViewerInterface;

class MainRequestHandler extends AbstractRequestHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return $this->makeResponse($this->get(ViewerInterface::class)->render('main'));
    }
}