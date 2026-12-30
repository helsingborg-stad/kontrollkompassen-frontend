<?php

declare(strict_types=1);

namespace KoKoP\Interfaces;

use JsonSerializable;

interface AbstractUser extends JsonSerializable
{
    public function getAccountName(): string;

    public function getGroups(): array;

    public function getCompanyName(): string;

    public function getDisplayName(): string;

    public function getLastName(): string;

    public function getMailAddress(): string;

    public function format(): object;

    public function isBasic(): bool;
}

