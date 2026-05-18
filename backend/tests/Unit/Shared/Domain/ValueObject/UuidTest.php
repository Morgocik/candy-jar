<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\ValueObject;

use App\Shared\Domain\Exception\InvalidUuidException;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class UuidTest extends TestCase
{
    public function testShouldGenerateUniqueUuids(): void
    {
        //Expect


        //Given


        //When
        $uuid1 = Uuid::generate();
        $uuid2 = Uuid::generate();

        //Then
        $this->assertNotEquals($uuid1->value, $uuid2->value);
    }

    public function testFromStringShouldPreserveValue(): void
    {
        //Given
        $uuid1 = Uuid::generate();
        $rawString = $uuid1->value;

        //When
        $uuid2 = Uuid::fromString($rawString);

        //Then
        $this->assertEquals($rawString, $uuid2->value);
    }

    public function testShouldThrowExceptionWhenFromStringIsNotAValidUuid(): void
    {
        //Expect
        $this->expectException(InvalidUuidException::class);

        //Given
        $invalidString = 'not-a-uuid';

        //When
        Uuid::fromString($invalidString);

    }

}
