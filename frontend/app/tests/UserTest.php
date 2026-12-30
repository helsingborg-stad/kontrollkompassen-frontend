<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use KoKoP\Helper\Config;
use KoKoP\Models\User;

final class UserTest extends TestCase
{
    protected User $user;

    protected function setUp(): void {
        $this->user = new User(null, (object) [
            'samaccountname' => 'samaccountname_value',
            'memberof'       => 'A=a,A=b,B=b,C=c,D=d,X=',
            'sn'             => 'sn_value',
            'displayname'    => 'displayname_value',
            'company'        => 'company_value',
            'mail'           => 'mail_value',
        ]);
    }

    public function testReturnsAccountNameSuccessfully(): void {
        $this->assertEquals('samaccountname_value', $this->user->getAccountName());
    }

    public function testReturnsLastNameSuccessfully(): void {
        $this->assertEquals('sn_value', $this->user->getLastName());
    }

    public function testReturnsDisplayNameSuccessfully(): void {
        $this->assertEquals('displayname_value', $this->user->getDisplayName());
    }

    public function testReturnsCompanyNameSuccessfully(): void {
        $this->assertEquals('company_value', $this->user->getCompanyName());
    }

    public function testReturnsMailAddressSuccessfully(): void {
        $this->assertEquals('mail_value', $this->user->getMailAddress());
    }

    public function testReturnsGroupsSuccessfully(): void {
        $this->assertEquals(
            ['a', 'b', 'c', 'd', '',],
            $this->user->getGroups()
        );
    }

    public function testFormatUserSuccessfully(): void {
        $this->assertEquals($this->user->format(), (object) [
            'firstname'      => 'Displayname_value',
            'lastname'       => 'Sn_value',
            'administration' => 'company_value',
        ]);
    }

    public function testReturnsDefaultValuesSuccessfully(): void {
        $user = new User(null, new stdClass);
        $this->assertEmpty($user->getAccountName());
        $this->assertEmpty($user->getLastName());
        $this->assertEmpty($user->getDisplayName());
        $this->assertEmpty($user->getCompanyName());
        $this->assertEmpty($user->getMailAddress());
        $this->assertEmpty($user->getGroups());
    }

    public function testSerializeJsonCorrectly(): void {
        $this->assertSame('{"samaccountname":"samaccountname_value","memberof":"0=a,1=b,2=c,3=d","company":"company_value","displayname":"displayname_value","sn":"sn_value","mail":"mail_value"}', json_encode($this->user));
    }

    public function testUserWithAdvancedGroupIsNotBasic(): void {
        $config = new Config(['ADVANCED_USER_AD_GROUPS' => ['ADV']]);
        $user = new User($config, (object) ['memberof' => 'CN=ADV,OU=Users']);

        $this->assertFalse($user->isBasic());
    }

    public function testUserWithOnlyOtherGroupsIsBasic(): void {
        $config = new Config(['ADVANCED_USER_AD_GROUPS' => ['ADV']]);
        $user = new User($config, (object) ['memberof' => 'CN=OTHER,OU=Users']);

        $this->assertTrue($user->isBasic());
    }
}
