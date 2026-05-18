<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

class InvalidUuidException extends DomainException
{
    public static function fromValue(string $value): self
    {
        return new self(sprintf('The value "%s" is not a valid UUID', $value));
    }
}
