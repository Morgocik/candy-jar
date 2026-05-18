<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Domain\ValueObject;

use App\Identity\Domain\Exception\InvalidEmailException;
use App\Identity\Domain\ValueObject\Email;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testEmailShouldBeValid(): void
    {
        //Given
        $rawString = 'jondoe@gmail.com';

        //When
        $email = Email::fromString($rawString);

        //Then
        $this->assertSame($rawString, $email->value);
    }

    public function testShouldThrowExceptionWhenEmailIsEmpty(): void
    {
        //Expect
        $this->expectException(InvalidEmailException::class);

        //Given
        $emptyString = '';

        //When
        Email::fromString($emptyString);

    }

    public function testShouldThrowExceptionWhenEmailIsNotValid(): void
    {
        //Expect
        $this->expectException(InvalidEmailException::class);

        //Given
        $invalidEmail = 'jondoe@.com';

        //When
        Email::fromString($invalidEmail);

    }

    public function testShouldAcceptUpperCaseEmailAndStoreLowercase(): void
    {
        //Given
        $raw = 'JONDOE@GMAIL.COM';

        //When
        $email = Email::fromString($raw);

        //Then
        $this->assertSame(strtolower($raw), $email->value);
    }

}
