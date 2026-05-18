<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use App\Shared\Domain\Exception\InvalidUuidException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

/** @consistent-constructor */
class Uuid
{
    protected function __construct(
        public private(set) string $value,
    ) {}

    public static function generate(): static
    {
        return new static(UuidV7::generate());
    }

    public static function fromString(string $rawString): static
    {
        try {
            return new static(UuidV7::fromString($rawString)->toRfc4122());
        } catch (InvalidArgumentException) {
            throw InvalidUuidException::fromValue($rawString);
        }
    }
}
