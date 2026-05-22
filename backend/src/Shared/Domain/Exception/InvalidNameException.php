<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

class InvalidNameException extends DomainException
{
    public static function tooShort(string $value, int $min): self
    {
        return new self(sprintf('Name "%s" is too short. Minimum length is %d, got %d.', $value, $min, strlen($value)));
    }

    public static function tooLong(string $value, int $max): self
    {
        return new self(sprintf('Name "%s" is too long. Maximum length is %d, got %d.', $value, $max, strlen($value)));
    }
}
