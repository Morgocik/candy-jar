<?php

declare(strict_types=1);

namespace App\Identity\Domain\Service;

use App\Identity\Domain\ValueObject\HashedPassword;

interface PasswordHasherInterface
{
    public function hash(string $plaintext): HashedPassword;
    public function verify(string $plaintext, HashedPassword $hash): bool;

}
