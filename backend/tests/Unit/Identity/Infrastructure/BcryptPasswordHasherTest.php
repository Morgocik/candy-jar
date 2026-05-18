<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Infrastructure;

use App\Identity\Domain\Exception\PasswordCannotBeEmptyException;
use App\Identity\Infrastructure\BcryptPasswordHasher;
use PHPUnit\Framework\TestCase;

class BcryptPasswordHasherTest extends TestCase
{
    public function testHashShouldNotStoreRawPassword(): void
    {
        //Given
        $secret = 'password';
        $hasher = new BcryptPasswordHasher();

        //When
        $hashedPassword = $hasher->hash($secret);

        //Then
        $this->assertNotSame($secret, $hashedPassword->value);
    }

    public function testHashShouldProduceVerifiableHash(): void
    {
        //Given
        $secret = 'password';
        $hasher = new BcryptPasswordHasher();

        //When
        $hashedPassword = $hasher->hash($secret);

        //Then
        $this->assertTrue(password_verify($secret, $hashedPassword->value));
    }

    public function testHashShouldProduceUniqueHashOnEachCall(): void
    {

        //Given
        $secret = 'password';
        $hasher = new BcryptPasswordHasher();


        //When
        $hashedPassword1 = $hasher->hash($secret);
        $hashedPassword2 = $hasher->hash($secret);

        //Then
        $this->assertNotSame($hashedPassword2->value, $hashedPassword1->value);
    }

    public function testShouldThrowExceptionWhenPasswordIsEmpty(): void
    {
        //Expect
        $this->expectException(PasswordCannotBeEmptyException::class);

        //Given
        $secret = '';
        $hasher = new BcryptPasswordHasher();

        //When
        $hasher->hash($secret);

    }
}
