<?php

declare(strict_types=1);

namespace KoKoP\Helper\ReportIntegrations\tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use KoKoP\Interfaces\AbstractRequest;
use KoKoP\Helper\Response;
use KoKoP\Helper\Config;
use KoKoP\Helper\ReportIntegrations\ReportIntegrations;
use KoKoP\Helper\ReportIntegrations\ReportIntegrationsConfig;

final class ReportIntegrationsTest extends TestCase
{
    #[Test]
    public function getAllIdsReturnsIds(): void {
        $conf = ReportIntegrationsConfig::createFromConfig(
            new Config([
                'API_URL' => 'https://api.example.com',
                'API_KEY' => '123',
            ])
        );

        $req = $this->createMock(AbstractRequest::class);
        $req->method('get')->willReturn(
            new Response(200, null, (object) [
                (object) ['id' => 'service-1'],
                (object) ['id' => 'service-2'],
            ])
        );

        $ids = new ReportIntegrations($conf, $req)->getAllIds('basic');
        $this->assertSame(['service-1', 'service-2'], $ids);
    }
}