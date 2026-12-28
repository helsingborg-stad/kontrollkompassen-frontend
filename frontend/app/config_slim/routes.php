<?php

declare(strict_types=1);

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use KoKoP\Action\HomeAction;
use KoKoP\Action\LoginAction;
use KoKoP\Action\LogoutAction;
use KoKoP\Action\UppslagAction;
use KoKoP\Action\UppslagBasicAction;
use KoKoP\Action\ForgotPasswordAction;
use KoKoP\Action\AdminAction;
use KoKoP\Action\TestAction;
use KoKoP\Middleware\RequireLoginMiddleware;

return function (App $app): void {
    $app->get('/', HomeAction::class);

    $app->get('/login', [LoginAction::class, 'index']);
    $app->post('/login', [LoginAction::class, 'login']);
    $app->get('/glomt-losenord', ForgotPasswordAction::class);
    $app->get('/logout', [LogoutAction::class, 'logout']);

    $app->group('', function (RouteCollectorProxy $g) {
        $g->get('/uppslag', [UppslagAction::class, 'index']);
        $g->post('/uppslag', [UppslagAction::class, 'fetch']);

        $g->get('/uppslag-enkel', [UppslagBasicAction::class, 'index']);
        $g->post('/uppslag-enkel', [UppslagBasicAction::class, 'fetch']);

        $g->get('/admin', AdminAction::class);
        $g->post('/admin/downloadHistory', [AdminAction::class, 'downloadHistory']);
    })->add(RequireLoginMiddleware::class);

    $app->get('/test', TestAction::class);
};
