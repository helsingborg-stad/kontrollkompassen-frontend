<?php

declare(strict_types=1);

namespace KoKoP\Helper\ReportIntegrations;

use KoKoP\Interfaces\AbstractRequest;

final readonly class ReportIntegrations implements IReportIntegrations
{
    public function __construct(
        private ReportIntegrationsConfig $config,
        private AbstractRequest $request,
    ) {}

    public function getAllIds(string $mode): array {
        $response = $this->request->get(
            $this->config->apiUrl . '/services',
            ['mode' => $mode],
            [
                'x-api-key'    => $this->config->apiKey,
                'content-type' => 'application/json',
            ]
        );

        if ($response->isErrorResponse()) {
            // TODO: handle error by logging
            return [];
        }

        $ids = [];
        foreach ($response->getContent() ?? [] as $c) {
            $ids[] = $c->id;
        }

        return $ids;
    }
}