<?php

namespace Quizz\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Coleo\RequestHandler\AbstractRequestHandler;
use Coleo\View\ViewerInterface;

class PageNotFoundRequestHandler extends AbstractRequestHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return $this->makeResponse($this->get(ViewerInterface::class)->render('404'), 404);
    }
}