<?php

declare(strict_types=1);

namespace KoKoP\Action;

use Psr\Http\Message\ResponseInterface as Response;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Helper\Stream\FileStream;
use KoKoP\Helper\Organization\OrganizationException;
use KoKoP\Enums\OrganizationErrorReason;
use KoKoP\Renderer\TemplateManager;

final readonly class AdminAction
{
    public function __construct(
        private AbstractConfig $config,
        private TemplateManager $template
    ) {}

    public function __invoke(Response $response): Response {
        $html = $this->template->render(self::class);
        $response->getBody()->write($html);
        return $response;
    }

    /**
     * @throws OrganizationException
     */
    public function downloadHistory(Response $response): Response {
        try {
            $fileStream = new FileStream(
                $this->config->getValue('API_KEY', '123abc'),
                $this->config->getValue('API_URL', '') . '/history/export/csv'
            );

            $responseWithBody = $response->withBody($fileStream->fetch([]));

            return $responseWithBody
                ->withHeader(
                    'Content-Type',
                    $fileStream->getContentType() ?: "text/csv"
                )
                ->withHeader(
                    'Content-Disposition',
                    "attachment; filename*=UTF-8''" . ($fileStream->getFilename() ?: "history.csv")
                );
        } catch (\TypeError $e) {
            throw new OrganizationException(OrganizationErrorReason::InvalidLengthSelected, $e);
        } catch (\Exception $e) {
            throw new OrganizationException(OrganizationErrorReason::ServiceError, $e);
        }
    }
}
