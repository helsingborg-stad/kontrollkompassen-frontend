<?php

declare(strict_types=1);

namespace KoKoP\Helper\ReportIntegrations;

use InvalidArgumentException;
use SensitiveParameter;
use KoKoP\Helper\Request;
use KoKoP\Interfaces\AbstractConfig;

final readonly class ReportIntegrationsConfig
{
    public function __construct(
        public string $apiUrl,
        #[SensitiveParameter] public string $apiKey
    ) {
        if (filter_var($apiUrl, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('invalid apiUrl');
        }

        if ($apiKey === '') {
            throw new InvalidArgumentException('missing apiKey');
        }
    }

    public static function createFromConfig(AbstractConfig $config): self {
        return new self(
            apiUrl: $config->getValue('API_URL', ''),
            apiKey: $config->getValue('API_KEY', ''),
        );
    }
}