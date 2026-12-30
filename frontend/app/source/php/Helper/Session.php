<?php

declare(strict_types=1);

namespace KoKoP\Helper;

use KoKoP\Interfaces\AbstractSecure;
use KoKoP\Interfaces\AbstractConfig;
use KoKoP\Interfaces\AbstractSession;
use KoKoP\Interfaces\AbstractCookie;
use KoKoP\Interfaces\AbstractUser;
use KoKoP\Models\User;

class Session implements AbstractSession
{
    protected string $name;
    protected string $expires;

    public function __construct(
        private readonly AbstractConfig $config,
        protected AbstractSecure $secure,
        protected AbstractCookie $cookie
    ) {
        $this->name = $config->getValue(
            'SESSION_COOKIE_NAME',
            "kokop_session"
        );

        $this->expires = (string) $config->getValue(
            'SESSION_COOKIE_EXPIRES',
            60 * 60 * 10
        );
    }

    public function getSessionName(): string {
        return $this->name;
    }

    public function getSessionExpiration(): int {
        return (int) $this->expires;
    }

    public function setSession(AbstractUser $user): bool {
        return $this->cookie->setCookie(
            $this->name,
            $this->secure->encrypt($user),
            (time() + (int) $this->expires)
        );
    }

    public function isValidSession(): bool {
        return (bool) $this->getUser();
    }

    public function getUser(): AbstractUser | false {
        $value = $this->cookie->getCookie($this->name);

        if ($value === null) {
            return false;
        }

        $data = $this->secure->decrypt($value);

        if (!is_object($data) || empty($data->samaccountname)) {
            return false;
        }

        return new User($this->config, $data);
    }

    public function endSession(): void {
        $this->cookie->removeCookie($this->name);
    }
}
