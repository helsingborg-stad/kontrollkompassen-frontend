<?php

declare(strict_types=1);

namespace KoKoP\Action;

use Psr\Http\Message\ResponseInterface as Response;
use KoKoP\Renderer\TemplateManager;

final readonly class ForgotPasswordAction
{
    public function __construct(private TemplateManager $template) {}

    public function __invoke(Response $response): Response {
        $html = $this->template->render(self::class);
        $response->getBody()->write($html);
        return $response;
    }
}
