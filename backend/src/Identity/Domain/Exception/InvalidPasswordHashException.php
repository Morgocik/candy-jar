<?php

declare(strict_types=1);

namespace App\Identity\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

class InvalidPasswordHashException extends DomainException
{
    public static function create(): self
    {
        return new self('Invalid password hash');
    }
}
