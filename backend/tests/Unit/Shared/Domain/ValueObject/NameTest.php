<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\ValueObject;

use App\Shared\Domain\Exception\InvalidNameException;
use App\Shared\Domain\ValueObject\Name;
use PHPUnit\Framework\TestCase;

class NameTest extends TestCase
{
    public function testShouldThrowExceptionWhenNameIsTooShort(): void
    {
        //Expect
        $this->expectException(InvalidNameException::class);

        //Given
        $name = 'A';

        //When
        Name::fromString($name);

    }

    public function testShouldThrowExceptionWhenNameIsTooLong(): void
    {
        //Expect
        $this->expectException(InvalidNameException::class);

        //Given
        $longName = str_repeat('a', 65);

        //When
        Name::fromString($longName);

    }

    public function testShouldReturnValidName(): void
    {
        //Given
        $raw = 'Jon Doe';

        //When
        $name = Name::fromString($raw);

        //Then
        $this->assertSame($raw, $name->value);
    }
}
