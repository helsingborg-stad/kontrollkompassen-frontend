<?php

declare(strict_types=1);

namespace KoKoP\Renderer;

use KoKoP\Interfaces\AbstractTemplateEngine;

class FakeTemplateEngine implements AbstractTemplateEngine
{
    public function render(string $view, array $data = []): string {
        return 'view=' . $view;
    }
}
