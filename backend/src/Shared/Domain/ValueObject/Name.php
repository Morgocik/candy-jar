<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use App\Shared\Domain\Exception\InvalidNameException;
use Stringable;

final readonly class Name implements Stringable
{
    public const int NAME_MIN_LENGTH = 2;
    public const int NAME_MAX_LENGTH = 64;

    private function __construct(
        public string $value,
    ) {}

    public static function fromString(string $value): self
    {
        if (strlen($value) < self::NAME_MIN_LENGTH) {
            throw InvalidNameException::tooShort($value, self::NAME_MIN_LENGTH);
        }
        if (strlen($value) > self::NAME_MAX_LENGTH) {
            throw InvalidNameException::tooLong($value, self::NAME_MAX_LENGTH);
        }

        return new self($value);

    }


    public function __toString(): string
    {
        return $this->value;
    }
}
