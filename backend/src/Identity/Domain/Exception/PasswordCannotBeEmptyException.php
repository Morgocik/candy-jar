<?php

declare(strict_types=1);

namespace App\Identity\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

class PasswordCannotBeEmptyException extends DomainException
{
    public static function create(): self
    {
        return new self('Password can not be empty');
    }
}
