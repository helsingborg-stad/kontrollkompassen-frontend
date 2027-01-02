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
            $apiKey = $this->config->getValue('API_KEY');
            $exportApiUrl = $this->config->getValue('API_URL') . '/export/json';
            $notificationApiUrl = $this->config->getValue('API_URL') . '/notification';

            $orgNo = $request->getParsedBody()['orgno'];
            $user = $this->session->getUser();

            $postRequest = new HelperRequest();
            $postResponse = $postRequest->post($exportApiUrl, [
                'orgNo'    => (string) $orgNo,
                'email'    => $user->getMailAddress(),
                'groups'   => $user->getGroups(),
                'services' => $this->reportIntegrations->getAllIds('basic'),
            ], ['x-api-key' => $apiKey,]);

            if ($postResponse->isErrorResponse()) {
                throw new OrganizationException(OrganizationErrorReason::ServiceError);
            }

            $data = $postResponse->getContent()->data ?? null;
            $orgName = $data->orgName ?? null;
            $checks = $data->checks ?? [];

            if (!isset($data->orgName) || $checks === []) {
                throw new OrganizationException(OrganizationErrorReason::ServiceError);
            }

            $checksAllZero = false;
            if ($checks !== null) {
                $hasAny = false;
                $allZero = true;
                foreach ($checks as $value) {
                    $hasAny = true;
                    if ((int) $value !== 0) {
                        $allZero = false;
                        break;
                    }
                }
                $checksAllZero = $hasAny && $allZero;
            }

            if (!$checksAllZero) {
                // Send notification if checks are not all zero
                $postNotificationResponse = $postRequest->post($notificationApiUrl, [
                    'toEmail' => $user->getMailAddress(),
                    'orgName' => $orgName,
                    'orgNo'   => (string) $orgNo,
                ], ['x-api-key' => $apiKey,]);

                if ($postNotificationResponse->isErrorResponse()) {
                    throw new OrganizationException(OrganizationErrorReason::ServiceError);
                }
            }

            $html = $this->template->render(self::class, [
                'action'    => $checksAllZero ? 'basic-lookup-ok' : 'basic-lookup-bad',
                'orgNo'     => $orgNo,
                'orgName'   => $orgName,
                'debugData' => json_encode($postResponse->getStatusCode()),
            ]);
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
