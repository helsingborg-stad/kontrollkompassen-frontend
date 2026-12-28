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
use KoKoP\Renderer\Template;

final readonly class LoginAction
{
    public function __construct(
        private AbstractSession $session,
        private AbstractAuth $auth,
        private Template $template
    ) {}

    public function index(Response $response): Response
    {
		// TODO: revert after 4/1-27
	    return $response
		    ->withHeader('Location', '/')
		    ->withStatus(302);

//        if ($this->session->isValidSession()) {
//            return $response
//                ->withHeader('Location', '/uppslag')
//                ->withStatus(302);
//        }
//
//        return $this->renderer->template(
//            $response,
//            self::class,
//            ['action' => null]
//        );
        return $this->template->render($response, self::class, ['action' => null]);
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
                return $this->template->render($response, self::class, [
                    'action'   => $action,
                    'username' => $username,
                ])->withStatus(400);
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

            return $this->template->render($response, self::class, [
                'action'   => $action,
                'username' => $username,
            ])->withStatus(403);
        }
    }
}
