<?php

declare(strict_types=1);

namespace KoKoP\Helper\ReportIntegrations\tests;

use KoKoP\Interfaces\AbstractRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use KoKoP\Helper\Config;
use KoKoP\Helper\ReportIntegrations\ReportIntegrations;
use KoKoP\Helper\ReportIntegrations\ReportIntegrationsConfig;

final class ReportIntegrationsTest extends TestCase
{
    #[Test]
    public function getAllIdsReturnArray(): void {
        $conf = ReportIntegrationsConfig::createFromConfig(
            new Config([
                'API_URL' => 'https://api.example.com',
                'API_KEY' => '123',
            ])
        );


        $this->assertIsArray(
            new ReportIntegrations(
                $conf,
                $this->createMock(AbstractRequest::class)
            )->getAllIds('basic')
        );
    }
}