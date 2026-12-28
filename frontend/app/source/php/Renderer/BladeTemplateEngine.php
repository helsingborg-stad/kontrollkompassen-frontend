<?php

declare(strict_types=1);

namespace KoKoP\Renderer;

use ComponentLibrary\Init;
use Exception;
use HelsingborgStad\BladeService\BladeServiceInterface;
use KoKoP\Interfaces\AbstractTemplateEngine;

class BladeTemplateEngine implements AbstractTemplateEngine
{
    static private ?BladeServiceInterface $blade = null;

    /**
     * @throws Exception
     */
    public function render(string $view, array $data = []): string {
        return $this->blade()->makeView($view, $data)->render();
    }

    /**
     * @throws Exception
     */
    private function blade(): BladeServiceInterface {
        return self::$blade ??= new Init(['viewPaths' => VIEWS_PATH])->getEngine();
    }
}
