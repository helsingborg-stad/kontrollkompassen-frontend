<?php

declare(strict_types=1);

namespace KoKoP\Helper\ReportIntegrations;

interface IReportIntegrations
{
    public function getAllIds(string $mode): array;
}