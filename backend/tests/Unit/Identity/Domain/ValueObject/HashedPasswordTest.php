<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Domain\ValueObject;

use App\Identity\Domain\Exception\InvalidPasswordHashException;
use App\Identity\Domain\ValueObject\HashedPassword;
use PHPUnit\Framework\TestCase;

class HashedPasswordTest extends TestCase
{
    public function testFromHashShouldWrapExistingHashWithoutRehashing(): void
    {

        //Given
        $existingHash = password_hash('password', PASSWORD_BCRYPT);

        //When
        $fromHash = HashedPassword::fromHash($existingHash);

        //Then
        $this->assertSame($existingHash, $fromHash->value);
    }

    public function testShouldThrowExceptionWhenHashIsNotValid(): void
    {
        //Expect
        $this->expectException(InvalidPasswordHashException::class);

        //Given
        $hash = 'invalid-hash';

        //When
        HashedPassword::fromHash($hash);

    }
}
