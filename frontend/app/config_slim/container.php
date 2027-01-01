<?php

declare(strict_types=1);

use KoKoP\Helper\ReportIntegrations\ReportIntegrationsConfig;
use function DI\{factory, autowire, get};

use Psr\Container\ContainerInterface;
use KoKoP\Helper\Auth\AuthFactory;
use KoKoP\Helper\CachableRequest;
use KoKoP\Helper\MemoryCache;
use KoKoP\Helper\RedisCache;
use KoKoP\Helper\Request;
use KoKoP\Helper\MissingEnvKeysException;
use KoKoP\Helper\DotEnvLoader;
use KoKoP\Helper\ConfigFactory;
use KoKoP\Helper\RequiredEnvs;
use KoKoP\Helper\Secure;
use KoKoP\Helper\Cookie;
use KoKoP\Helper\Session;
use KoKoP\Helper\Organization\Organization;
use KoKoP\Helper\ReportIntegrations\IReportIntegrations;
use KoKoP\Helper\ReportIntegrations\ReportIntegrations;
use KoKoP\Interfaces\AbstractAuth;
use KoKoP\Interfaces\AbstractCache;
use KoKoP\Interfaces\AbstractRequest;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractSecure;
use KoKoP\Interfaces\AbstractCookie;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Interfaces\AbstractOrganization;
use KoKoP\Interfaces\AbstractTemplateEngine;
use KoKoP\Renderer\BladeTemplateEngine;

return [
    AbstractConfig::class => function () {
        try {
            return ConfigFactory::create(
                new DotEnvLoader(BASE_PATH . '../'),
                new RequiredEnvs());
        } catch (MissingEnvKeysException $e) {
            echo $e->getMessage();
            exit(1);
        }
    },

    AbstractSecure::class       => autowire(Secure::class),
    AbstractCookie::class       => autowire(Cookie::class),
    AbstractSession::class      => autowire(Session::class),
    AbstractOrganization::class => autowire(Organization::class),

    AbstractCache::class => fn(AbstractConfig $config, AbstractSecure $secure) => $config->getValue('PREDIS')
        ? new RedisCache($config, $secure)
        : new MemoryCache($secure),

    AbstractRequest::class => autowire(CachableRequest::class)
        ->constructorParameter('request', get(Request::class)),
    AbstractAuth::class    => factory([AuthFactory::class, 'create']),

    ReportIntegrationsConfig::class =>
        fn(ContainerInterface $c) => ReportIntegrationsConfig::createFromConfig(
            $c->get(AbstractConfig::class)
        ),

    IReportIntegrations::class    => autowire(ReportIntegrations::class),
    AbstractTemplateEngine::class => autowire(BladeTemplateEngine::class),
];
