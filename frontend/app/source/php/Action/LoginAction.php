<?php

declare(strict_types=1);

namespace KoKoP\Action;


use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use KoKoP\Helper\Auth\AuthException;
use KoKoP\Helper\Validate as Validate;
use KoKoP\Enums\AuthErrorReason;
use KoKoP\Interfaces\AbstractAuth;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Renderer\TemplateManager;

final readonly class LoginAction
{
    public function __construct(
        private AbstractSession $session,
        private AbstractAuth $auth,
        private TemplateManager $template
    ) {}

    public function index(Response $response): Response {
        // TODO: revert after 4/1-27
        // return $response
        //    ->withHeader('Location', '/')
        //    ->withStatus(302);

        if ($this->session->isValidSession()) {
            return $response
                ->withHeader('Location', '/uppslag')
                ->withStatus(302);
        }

        $html = $this->template->render(self::class);
        $response->getBody()->write($html);
        return $response;
    }

    public function login(Request $request, Response $response): Response {
        try {
            $body = $request->getParsedBody();
            $username = $body['username'] ?? false;
            $password = $body['password'] ?? false;

            $action = match (true) {
                !Validate::username($username) => 'login-error-username',
                !Validate::password($password) => 'login-error-password',
                default => null,
            };

            if ($action) {
                $html = $this->template->render(self::class, [
                    'action'   => $action,
                    'username' => $username,
                ]);
                $response->getBody()->write($html);
                return $response->withStatus(400);
            }

            $this->session->setSession(
                $this->auth->authenticate($username, $password)
            );

            return $response
                ->withHeader('Location', '/uppslag')
                ->withStatus(302);
        } catch (AuthException $e) {
            match (AuthErrorReason::from($e->getCode())) {
                AuthErrorReason::Unauthorized => $action = 'login-error-no-access',
                default => $action = 'login-error',
            };

            $html = $this->template->render(self::class,
                [
                    'action'   => $action,
                    'username' => $username,
                ]
            );
            $response->getBody()->write($html);
            return $response->withStatus(403);
        }
    }
}
