<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use KoKoP\Helper\Secure;
use KoKoP\Helper\Config;
use Random\RandomException;

final class SecureTest extends TestCase
{
    private Secure $secure;

    protected function setUp(): void {
        $this->secure = new Secure(new Config([]));
    }

    public function testReturnObjectWhenDecryptAndEncryptArray(): void {
        $value = [
            'data1' => 10,
            'data2' => 'value',
        ];
        $encrypt = $this->secure->encrypt($value);
        $decrypt = $this->secure->decrypt($encrypt);

        $this->assertEquals((array) $decrypt, $value);
    }

    public function testReturnNullWhenDecryptAndEncryptString(): void {
        $encrypt = $this->secure->encrypt('data');
        $decrypt = $this->secure->decrypt($encrypt);

        $this->assertEquals($decrypt, null);
    }

    public function testReturnObjectWhenDecryptAndEncryptObject(): void {
        $value = (object) [
            'data1' => 10,
            'data2' => 'value',
        ];
        $encrypt = $this->secure->encrypt($value);
        $decrypt = $this->secure->decrypt($encrypt);

        $this->assertEquals($decrypt, $value);
    }

    public function testRejectsTamperedData(): void {
        $original = '{"group":"BASIC"}';
        $forged = '{"group":"ADMIN"}';

        $raw = base64_decode($this->secure->encrypt($original));
        $offset = strlen($raw) - strlen($original);
        $tampered = substr($raw, 0, $offset) . (substr($raw, $offset) ^ $original ^ $forged);

        $this->assertNull($this->secure->decrypt(base64_encode($tampered)));
    }

    public function testSameDataIsEncryptedDifferentEachTime(): void {
        $this->assertNotSame(
            $this->secure->encrypt(['a' => 1]),
            $this->secure->encrypt(['a' => 1])
        );
    }

    public function testRejectsOldFormat(): void {
        $old = openssl_encrypt('{"a":1}', 'AES-128-CTR', 'ABCDEFGHIJ', 0, 'ABCDEFGHIJKLMNOP');

        $this->assertNull($this->secure->decrypt($old));
    }

    /**
     * @throws RandomException
     */
    public function testRejectsDataEncryptedWithAnotherKey(): void {
        $other = new Secure(new Config(['ENCRYPT_KEY' => 'another-key']));

        $this->assertNull($this->secure->decrypt($other->encrypt(['a' => 1])));
    }
}
