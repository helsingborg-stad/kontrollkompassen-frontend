<?php

declare(strict_types=1);

use KoKoP\Helper\Auth\AuthException;
use PHPUnit\Framework\TestCase;
use KoKoP\Helper\Auth\Auth;
use KoKoP\Enums\AuthErrorReason;
use KoKoP\Helper\Config;
use KoKoP\Helper\Request;
use KoKoP\Helper\Response;
use KoKoP\Interfaces\AbstractRequest;

final class AuthTest extends TestCase
{
    private object $data;

    protected function setUp(): void {
        $this->data = (object) [(object) [
            'sn'                         => 'sn',
            'title'                      => 'title',
            'postalcode'                 => 'postalcode',
            'physicaldeliveryofficename' => 'physicaldeliveryofficename',
            'displayname'                => 'displayname',
            'memberof'                   => 'CN=cn,CN=hepp,CN=happ,OU=ou,DC=dc',
            'department'                 => 'department',
            'company'                    => 'company',
            'streetaddress'              => 'streetaddress',
            'useraccountcontrol'         => 'useraccountcontrol',
            'lastlogon'                  => 'lastlogon',
            'primarygroupid'             => 'primarygroupid',
            'samaccountname'             => 'samaccountname',
            'userprincipalname'          => 'userprincipalname',
            'mail'                       => 'mail',
            'dn'                         => 'dn',
        ]];
    }

    /**
     * @throws AuthException
     */
    public function testSuccessfullAuthentication(): void {
        $mock = $this->createConfiguredMock(
            AbstractRequest::class,
            [
                'get'  => new Response(200, null, null),
                'post' => new Response(200, null, $this->data),
            ],
        );
        $auth = new Auth(new Config(['ADVANCED_USER_AD_GROUPS' => ['cn']]), $mock);
        $user = $auth->authenticate('samaccountname', 'samaccountname');

        $this->assertEquals('samaccountname', $user->getAccountName());
    }

    public function testInvalidCredentialsException(): void {
        $mock = $this->createConfiguredMock(
            AbstractRequest::class,
            [
                'get'  => new Response(200, null, null),
                'post' => new Response(200, null, new stdClass()),
            ],
        );

        $auth = new Auth(new Config([]), $mock);

        $error = AuthErrorReason::InvalidCredentials->value;
        $this->expectException('KoKoP\Helper\Auth\AuthException');
        $this->expectExceptionCode($error);

        $auth->authenticate('samaccountname', 'samaccountname');
    }

    public function testHttpErrorException(): void {
        $mock = $this->createConfiguredMock(
            AbstractRequest::class,
            [
                'get'  => new Response(200, null, null),
                'post' => new Response(401, null, null),
            ],
        );

        $auth = new Auth(new Config([]), $mock);

        $error = AuthErrorReason::HttpError->value;
        $this->expectException('KoKoP\Helper\Auth\AuthException');
        $this->expectExceptionCode($error);

        $auth->authenticate('samaccountname', 'samaccountname');
    }

    public function testConfigValuesAreRespected(): void {
        $auth = new Auth(new Config([
            'MS_AUTH' => 'MS_AUTH_VALUE',
        ]), new Request());

        $this->assertEquals('MS_AUTH_VALUE', $auth->getEndpoint());
    }

    public function testConfigHasDefaultValues(): void {
        $auth = new Auth(new Config([]), new Request());

        $this->assertEquals('', $auth->getEndpoint());
    }
}
