<?php

declare(strict_types=1);

namespace KoKoP\Services;

use KoKoP\Interfaces\AbstractCache;
use KoKoP\Interfaces\AbstractRequest;
use KoKoP\Interfaces\AbstractAuth;
use KoKoP\Interfaces\AbstractSecure;
use KoKoP\Interfaces\AbstractServices;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractOrganization;

readonly class RuntimeServices implements AbstractServices
{
    public function __construct(
        private AbstractConfig       $config,
        private AbstractSecure       $secure,
        private AbstractSession      $session,
        private AbstractCache        $cache,
        private AbstractRequest      $request,
        private AbstractAuth         $auth,
        private AbstractOrganization $organization,
    ) {}

    public function getRequestService(): AbstractRequest
    {
        return $this->request;
    }

    public function getCacheService(): AbstractCache
    {
        return $this->cache;
    }

    public function getSessionService(): AbstractSession
    {
        return $this->session;
    }

    public function getAuthService(): AbstractAuth
    {
        return $this->auth;
    }

    public function getSecureService(): AbstractSecure
    {
        return $this->secure;
    }

    public function getConfigService(): AbstractConfig
    {
        return $this->config;
    }

    public function getOrganizationService(): AbstractOrganization
    {
        return $this->organization;
    }
}
