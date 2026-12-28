<?php

declare(strict_types=1);

namespace KoKoP\Interfaces;

interface AbstractTemplateEngine
{
    public function render(string $view, array $data = []): string;
}
