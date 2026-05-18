<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure;

use App\Identity\Domain\Exception\PasswordCannotBeEmptyException;
use App\Identity\Domain\Service\PasswordHasherInterface;
use App\Identity\Domain\ValueObject\HashedPassword;

class BcryptPasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plaintext): HashedPassword
    {
        if (strlen($plaintext) === 0) {
            throw PasswordCannotBeEmptyException::create();
        }
        $hash = password_hash($plaintext, PASSWORD_BCRYPT);
        return HashedPassword::fromHash($hash);
    }

    public function verify(string $plaintext, HashedPassword $hash): bool
    {
        return password_verify($plaintext, $hash->value);
    }
}
