<?php

declare(strict_types=1);

namespace KoKoP\Middleware;

use KoKoP\Interfaces\AbstractSession;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

final readonly class RequireAdvancedUserMiddleware implements MiddlewareInterface
{
    public function __construct(private AbstractSession $session) {}

    public function process(Request $request, RequestHandler $handler): Response {
        $user = $this->session->getUser();

        if (!$user || $user->isBasic()) {
            return new SlimResponse()
                ->withHeader('Location', '/uppslag-enkel')
                ->withStatus(302);
        }

        return $handler->handle($request);
    }
}