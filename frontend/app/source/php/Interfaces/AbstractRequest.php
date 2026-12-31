<?php

declare(strict_types=1);

namespace KoKoP\Interfaces;

interface AbstractRequest
{
    public function get(
        string $url,
        array $queryParams = [],
        array $headers = []
    ): AbstractResponse;

    public function post(
        string $url,
        array $data = [],
        array $headers = []
    ): AbstractResponse;
}
