<?php

declare(strict_types=1);

namespace KoKoP\Action;

use KoKoP\Interfaces\AbstractSession;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final readonly class LogoutAction
{
    public function __construct(private AbstractSession $session) {}

    public function logout(Request $request, Response $response): Response
    {
        $this->session->endSession();

        $request->withAttribute('action', 'logoutmsg');

        return $response
            ->withHeader('Location', '/')
            ->withStatus(302);
    }
}
