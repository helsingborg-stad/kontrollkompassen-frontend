<?php

declare(strict_types=1);

namespace KoKoP\Interfaces;

use KoKoP\Helper\MissingEnvKeysException;

interface AbstractRequiredEnvs
{
    /**
     * @throws MissingEnvKeysException
     */
    public function validate(array $envs): void;
}
