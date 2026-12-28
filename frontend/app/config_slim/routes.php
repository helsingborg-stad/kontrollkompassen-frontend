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
    $app->group('', function (RouteCollectorProxy $g) {
        $g->get('/', HomeAction::class);
        $g->get('/login', [LoginAction::class, 'index']);
        $g->post('/login', [LoginAction::class, 'login']);
        $g->get('/glomt-losenord', ForgotPasswordAction::class);
    });

    $app->get('/logout', [LogoutAction::class, 'logout']);

    $app->group('', function (RouteCollectorProxy $g) {
        $g->get('/uppslag', [UppslagAction::class, 'index']);
        $g->post('/uppslag', [UppslagAction::class, 'fetch']);

        $g->get('/uppslag-enkel', UppslagBasicAction::class);
        $g->post('/uppslag-enkel', [UppslagBasicAction::class, 'fetch']);

        $g->get('/admin', AdminAction::class);
        $g->post('/admin/downloadHistory', [AdminAction::class, 'downloadHistory']);
    })->add(RequireLoginMiddleware::class);

    $app->get('/test', TestAction::class);
};
