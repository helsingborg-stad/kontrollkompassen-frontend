<?php

declare(strict_types=1);

namespace KoKoP\Middleware;

use KoKoP\Interfaces\AbstractSession;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

final readonly class RequireLoginMiddleware implements MiddlewareInterface
{
    public function __construct(private AbstractSession $session) {}

    public function process(Request $request, RequestHandler $handler): Response {
        if (!$this->session->isValidSession()) {
            return new SlimResponse()
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        // Logged in: continue
        return $handler->handle($request);
    }
}