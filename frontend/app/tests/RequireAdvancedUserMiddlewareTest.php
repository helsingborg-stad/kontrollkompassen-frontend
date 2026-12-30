<?php

declare(strict_types=1);

use KoKoP\Helper\Config;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Middleware\RequireAdvancedUserMiddleware;
use KoKoP\Models\User;
use PHPUnit\Framework\TestCase;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Response;

final class RequireAdvancedUserMiddlewareTest extends TestCase
{
    private function createMiddleware(string $memberof): RequireAdvancedUserMiddleware {
        $config = new Config(['ADVANCED_USER_AD_GROUPS' => ['ADV']]);
        $user = new User($config, (object) ['memberof' => $memberof]);
        $session = $this->createConfiguredStub(AbstractSession::class, ['getUser' => $user]);

        return new RequireAdvancedUserMiddleware($session);
    }

    public function testBasicUserIsRedirected(): void {
        $request = new ServerRequestFactory()->createServerRequest('POST', '/uppslag');
        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects($this->never())->method('handle');

        $response = $this->createMiddleware('CN=OTHER')->process($request, $handler);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame('/uppslag-enkel', $response->getHeaderLine('Location'));
    }

    public function testAdvancedUserIsLetThrough(): void {
        $request = new ServerRequestFactory()->createServerRequest('POST', '/uppslag');
        $expected = new Response();
        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects($this->once())->method('handle')->willReturn($expected);

        $response = $this->createMiddleware('CN=ADV')->process($request, $handler);

        $this->assertSame($expected, $response);
    }
}