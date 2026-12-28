<?php

declare(strict_types=1);

namespace KoKoP\Renderer;

use Psr\Http\Message\ResponseInterface as Response;
use Slim\Flash\Messages;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Interfaces\AbstractTemplateEngine;

final readonly class Template
{
    public function __construct(
        private AbstractSession $session,
        private AbstractConfig $config,
        private AbstractTemplateEngine $templateEngine,
        private Messages $flash,
    ) {}

    public function render(
        Response $response,
        string $template,
        array $data = []
    ): Response {
        $user = $this->session->getUser();

        $sharedData = [
            'flash'           => $this->flash,
            'assets'          => self::getAssets(),
            'formattedUser'   => $user ? $user->format() : null,
            'isAuthenticated' => $this->session->isValidSession(),
            'debugResponse'   => $this->config->getValue('DEBUG'),
        ];

        $html = $this->templateEngine->render(
            self::getView($template),
            [...$sharedData, ...$data],
        );

        $response
            ->getBody()
            ->write(preg_replace('/(id|href)=""/', '', $html));

        return $response;
    }

    private static function getView($template): string {
        preg_match('/KoKoP\\\Action\\\(.*?)Action/', $template, $matches);
        return 'pages.' . strtolower($matches[1] ?? '');
    }

    private static function getAssets(): array | bool {
        $manifest = BASE_PATH . 'assets/dist/manifest.json';

        if (!file_exists($manifest)) {
            return false;
        }

        return array_map(
            fn($file) => [
                'file' => $file,
                'type' => pathinfo($file, PATHINFO_EXTENSION),
                'id'   => md5($file),
            ],
            json_decode(file_get_contents($manifest), true)
        );
    }
}
