<?php

declare(strict_types=1);

namespace App\Identity\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

class InvalidEmailException extends DomainException
{
    public static function fromValue(string $value): self
    {
        return new self(sprintf('The value "%s" is not a valid email', $value));
    }
}
