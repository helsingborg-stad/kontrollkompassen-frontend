<?php

declare(strict_types=1);

namespace KoKoP\Action;

use DI\Attribute\Inject;
use KoKoP\Interfaces\AbstractSession;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final readonly class LogoutAction
{
    #[Inject]
    private AbstractSession $session;

    public function logout(Request $request, Response $response): Response {
        $this->session->endSession();

        $request->withAttribute('action', 'logout');

        return $response
            ->withHeader('Location', '/')
            ->withStatus(302);
    }
}
