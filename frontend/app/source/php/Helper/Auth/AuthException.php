<?php

declare(strict_types=1);

namespace KoKoP\Helper\Auth;

use Exception;
use KoKoP\Enums\AuthErrorReason;

class AuthException extends Exception
{
    function __construct(AuthErrorReason $r) {
        $message = match ($r) {
            AuthErrorReason::HttpError => "Authenticeringsservern svarade inte",
            AuthErrorReason::InvalidCredentials => "Felaktig användarinformation",
            AuthErrorReason::Unauthorized => "Ej auktoriserad",
        };

        parent::__construct($message, $r->value);
    }
}
