<?php

declare(strict_types=1);

namespace KoKoP\Action;

use Psr\Http\Message\ResponseInterface as Response;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Renderer\BladeTemplateRenderer;
use KoKoP\Helper\Stream\FileStream;
use KoKoP\Helper\Organization\OrganizationException;
use KoKoP\Enums\OrganizationErrorReason;

final readonly class AdminAction
{
    public function __construct(
        private AbstractSession $session,
        private AbstractConfig $config,
        private BladeTemplateRenderer $renderer
    ) {}

    public function __invoke(Response $response): Response
    {
        if (!$this->session->isValidSession()) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        $userGroups = $this->session->getUser()->getGroups();
        $isBasicUser = empty($userGroups);

        if ($isBasicUser) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        return $this->renderer
            ->template(
                $response,
                self::class
            );
    }

    /**
     * @throws OrganizationException
     */
    public function downloadHistory(Response $response): Response {
        if (!$this->session->isValidSession()) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        $userGroups = $this->session->getUser()->getGroups();
        $isBasicUser = empty($userGroups);

        if ($isBasicUser) {
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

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
