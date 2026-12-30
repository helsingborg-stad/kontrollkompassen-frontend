<?php

declare(strict_types=1);

namespace KoKoP\Helper;

use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractEnvLoader;
use KoKoP\Interfaces\AbstractRequiredEnvs;

class ConfigFactory
{
    public static function create(
        AbstractEnvLoader $envLoader,
        AbstractRequiredEnvs $requiredEnvs
    ): AbstractConfig {
        $envs = $envLoader->load();

        $requiredEnvs->validate($envs);

        $normalized = [];

        foreach ($envs as $key => $value) {
            if (is_string($value) && self::_isJson($value)) {
                $normalized[$key] = json_decode($value, true);
                continue;
            }

            if (is_string($value) && str_contains($value, ',')) {
                $normalized[$key] = array_map('trim', explode(',', $value));
                continue;
            }

            $normalized[$key] = $value;
        }

        return new Config($normalized);
    }

    private static function _isJson(string $s): bool
    {
        return (json_validate($s));
    }
}
