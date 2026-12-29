<?php

declare(strict_types=1);

namespace KoKoP\Action;

use DI\Attribute\Inject;
use Psr\Http\Message\ResponseInterface as Response;
use KoKoP\Renderer\TemplateManager;

final readonly class HomeAction
{
    #[Inject]
    private TemplateManager $template;

    public function __invoke(Response $response): Response {
        $html = $this->template->render(self::class);
        $response->getBody()->write($html);
        return $response;
    }
}
