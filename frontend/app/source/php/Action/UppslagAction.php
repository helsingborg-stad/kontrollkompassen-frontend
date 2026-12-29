<?php

declare(strict_types=1);

namespace KoKoP\Action;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use KoKoP\Enums\OrganizationErrorReason;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractOrganization;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Renderer\TemplateManager;
use KoKoP\Helper\Organization\OrganizationException;
use KoKoP\Helper\Request as HelperRequest;


final readonly class UppslagAction
{
    public function __construct(
        private AbstractSession $session,
        private AbstractConfig $config,
        private AbstractOrganization $organization,
        private TemplateManager $template
    ) {}

    private function isBasicUser(): bool {
        return empty($this->session
            ->getUser()
            ->getGroups()
        );
    }

    /**
     * @throws OrganizationException
     */
    public function __invoke(Response $response): Response {
        if ($this->isBasicUser()) {
            return $response
                ->withHeader('Location', '/uppslag-enkel')
                ->withStatus(302);
        }

        $html = $this->template->render(self::class, ['services' => self::getServicesList()]);
        $response->getBody()->write($html);
        return $response;
    }

    public function fetch(Request $request, Response $response): Response {
        $selectedServices = @$request->getParsedBody()['selectedservices'];

        try {
            $orgNo = @$request->getParsedBody()['orgno'];

            return $this->organization->generateDownload(
                $response,
                $this->session->getUser(),
                $this->organization->validateOrgNo($orgNo),
                $selectedServices
            );
        } catch (OrganizationException $e) {
            $html = $this->template->render(
                self::class,
                [
                    'action'       => 'orgno-malformed',
                    'orgNo'        => $orgNo ?? null,
                    'services'     => array_map(
                        function ($s) use ($selectedServices) {
                            $s['checked'] = in_array($s['id'], $selectedServices ?? [], true);
                            return $s;
                        },
                        self::getServicesList()
                    ),
                    'errorMessage' => $e->getMessage(),
                ]
            );
            $response->getBody()->write($html);
            return $response->withStatus($e->getDetails()['httpErrorCode']);
        }
    }

    /**
     * @throws OrganizationException
     */
    private function getServicesList(): array {
        $apiKey = $this->config->getValue('API_KEY', '');
        $servicesUrl = $this->config->getValue('API_URL', '') . '/services';

        $servicesListRequest = new HelperRequest();
        $servicesListResponse = $servicesListRequest->get($servicesUrl, [
            'mode' => 'advanced',
        ], [
            'X-API-KEY'    => $apiKey,
            'content-type' => 'application/json',
        ]);

        if ($servicesListResponse->getStatusCode() !== 200) {
            throw new OrganizationException(OrganizationErrorReason::ServiceError);
        }

        $servicesListData = $servicesListResponse->getContent();
        $services = [];

        foreach ($servicesListData as $value) {
            $services[] = [
                'id'      => $value->id,
                'label'   => $value->label,
                'checked' => $value->checked,
            ];
        }

        return $services;
    }
}
