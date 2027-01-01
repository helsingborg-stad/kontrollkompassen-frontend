<?php

declare(strict_types=1);

namespace KoKoP\Action;

use Exception;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Enums\OrganizationErrorReason;
use KoKoP\Helper\Organization\OrganizationException;
use KoKoP\Helper\ReportIntegrations\IReportIntegrations;
use KoKoP\Renderer\TemplateManager;
use KoKoP\Helper\Request as HelperRequest;

readonly final class UppslagBasicAction
{
    public function __construct(
        private AbstractSession $session,
        private AbstractConfig $config,
        private IReportIntegrations $reportIntegrations,
        private TemplateManager $template
    ) {}

    public function __invoke(Response $response): Response {
        $html = $this->template->render(self::class);
        $response->getBody()->write($html);
        return $response;
    }

    public function fetch(Request $request, Response $response): Response {
        try {
            $orgNo = $request->getParsedBody()['orgno'];

            $apiUrl = $this->config->getValue('API_URL', '') . '/export/json';
            $apiNotificationUrl = $this->config->getValue('API_URL', '') . '/notification';
            $apiKey = $this->config->getValue('API_KEY', '');
            $user = $this->session->getUser();

            $postRequest = new HelperRequest();
            $postResponse = $postRequest->post($apiUrl, [
                'orgNo'    => (string) $orgNo,
                'email'    => $user->getMailAddress(),
                'sgSroups' => $user->getGroups(),
                'services' => $this->reportIntegrations->getAllIds('basic'),
            ], [
                'x-api-key'    => $apiKey,
                'content-type' => 'application/json',
            ]);

            $responseData = $postResponse->getContent();

            if ($postResponse->isErrorResponse()) {
                throw new OrganizationException(OrganizationErrorReason::ServiceError);
            }

            $data = $responseData->data;

            $orgName = $data->orgName;

            $checksAllZero = false;
            $checks = $data->checks ?? null;

            if ($checks !== null) {
                $hasAny = false;
                $allZero = true;
                foreach ((array) $checks as $value) {
                    $hasAny = true;
                    if ((int) $value !== 0) {
                        $allZero = false;
                        break;
                    }
                }
                $checksAllZero = $hasAny && $allZero;
            }

            if (!$checksAllZero) {
                // Send notification
                $postNotificationRequest = new HelperRequest();
                $postNotificationResponse = $postNotificationRequest->post($apiNotificationUrl, [
                    'toEmail' => $user->getMailAddress(),
                    'orgName' => $orgName,
                    'orgNo'   => (string) $orgNo,
                ], [
                    'x-api-key'    => $apiKey,
                    'content-type' => 'application/json',
                ]);

                if ($postNotificationResponse->getStatusCode() !== 200) {
                    throw new OrganizationException(OrganizationErrorReason::ServiceError);
                }
            }

            $html = $this->template->render(self::class,
                [
                    'action'    => $checksAllZero ? 'basic-lookup-ok' : 'basic-lookup-bad',
                    'orgNo'     => $orgNo,
                    'orgName'   => $orgName,
                    'debugData' => json_encode($postResponse->getStatusCode()),
                ]
            );
            $response->getBody()->write($html);
            return $response;
        } catch (Exception $e) {
            $html = $this->template->render(self::class,
                [
                    'action'       => 'orgno-malformed',
                    'orgNo'        => $orgNo ?? null,
                    'errorMessage' => $e->getMessage(),
                ]
            );
            $response->getBody()->write($html);
            return $response->withStatus(500, $e->getMessage());
        }
    }
}
