<?php

declare(strict_types=1);

namespace App\Identity\Domain\ValueObject;

use App\Identity\Domain\Exception\InvalidEmailException;

final readonly class Email
{
    private function __construct(
        public string $value,
    ) {}

    public static function fromString(string $raw): self
    {
        $normalized = strtolower($raw);

        if (filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            throw InvalidEmailException::fromValue($raw);
        }

        return new self($normalized);
    }
}
