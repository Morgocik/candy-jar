<?php

declare(strict_types=1);

namespace App\Identity\Domain\ValueObject;

use App\Identity\Domain\Exception\InvalidPasswordHashException;

readonly class HashedPassword
{
    private function __construct(
        public string $value,
    ) {}

    public static function fromHash(string $hash): self
    {
        if (password_get_info($hash)['algo'] === null) {
            throw InvalidPasswordHashException::create();
        }

        return new self($hash);
    }
}
