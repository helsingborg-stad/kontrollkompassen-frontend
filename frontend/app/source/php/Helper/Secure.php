<?php

declare(strict_types=1);

namespace KoKoP\Helper;

use KoKoP\Interfaces\AbstractSecure;
use KoKoP\Interfaces\AbstractConfig;
use Random\RandomException;

class Secure implements AbstractSecure
{
    private const string CIPHER = 'aes-256-gcm';
    private const int NONCE_LENGTH = 12;
    private const int TAG_LENGTH = 16;

    private string $key;

    public function __construct(AbstractConfig $config) {
        $this->key = hash('sha256', $config->getValue('ENCRYPT_KEY', 'ABCDEFGHIJ'), true);
    }

    /**
     * @throws RandomException
     */
    public function encrypt(mixed $data): string | false {
        if (is_array($data) || is_object($data)) {
            $data = json_encode($data);
        }

        $nonce = random_bytes(self::NONCE_LENGTH);
        $tag = '';
        $encrypted = openssl_encrypt(
            $data,
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            '',
            self::TAG_LENGTH
        );

        return $encrypted === false
            ? false
            : base64_encode($nonce . $tag . $encrypted);
    }

    public function decrypt(string $data): mixed {
        $raw = base64_decode($data, true);

        if ($raw === false || strlen($raw) < self::NONCE_LENGTH + self::TAG_LENGTH) {
            return null;
        }

        $decrypted = openssl_decrypt(
            substr($raw, self::NONCE_LENGTH + self::TAG_LENGTH),
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            substr($raw, 0, self::NONCE_LENGTH),
            substr($raw, self::NONCE_LENGTH, self::TAG_LENGTH)
        );

        return $decrypted === false
            ? null
            : json_decode($decrypted);
    }
}
