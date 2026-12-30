<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use KoKoP\Helper\Config;
use KoKoP\Helper\MemoryCookie;
use KoKoP\Helper\Secure;
use KoKoP\Helper\Session;
use KoKoP\Models\User;

final class SessionTest extends TestCase
{
    protected Session $session;

    protected function setUp(): void {
        $config = new Config([]);
        $secure = new Secure($config);

        $this->session = new Session($config, $secure, new MemoryCookie());
    }

    public function testReturnsInvalidSession(): void {
        $this->assertFalse($this->session->isValidSession());
    }

    public function testReturnsValidSession(): void {
        $user = new User(null, (object) [
            'samaccountname' => 'hardy',
        ]);

        $this->session->setSession($user);
        $this->assertTrue($this->session->isValidSession());
    }

    public function testConfigValuesAreRespected(): void {
        $config = new Config([
            'SESSION_COOKIE_NAME'    => 'SessionName',
            'SESSION_COOKIE_EXPIRES' => '100',
        ]);

        $session = new Session($config, new Secure($config), new MemoryCookie());

        $this->assertEquals('SessionName', $session->getSessionName());
        $this->assertEquals(100, $session->getSessionExpiration());
    }

    public function testConfigHasDefaultValues(): void {
        $config = new Config([]);
        $session = new Session($config, new Secure($config), new MemoryCookie());

        $this->assertEquals('kokop_session', $session->getSessionName());
        $this->assertEquals(36000, $session->getSessionExpiration());
    }
}
