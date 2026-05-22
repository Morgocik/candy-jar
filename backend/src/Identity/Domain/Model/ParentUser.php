<?php

declare(strict_types=1);

namespace App\Identity\Domain\Model;

use App\Identity\Domain\Event\ParentRegisteredEvent;
use App\Identity\Domain\ValueObject\Email;
use App\Identity\Domain\ValueObject\HashedPassword;
use App\Identity\Domain\ValueObject\ParentId;
use App\Shared\Domain\Aggregate\AggregateRoot;
use App\Shared\Domain\ValueObject\Name;

class ParentUser extends AggregateRoot
{
    private function __construct(
        public private(set) ParentId $id,
        public private(set) Email $email,
        public private(set) Name $name,
        public private(set) HashedPassword $hashedPassword,
    ) {}

    public static function register(Email $email, HashedPassword $hashedPassword, Name $name): self
    {
        $parent = new self(ParentId::generate(), $email, $name, $hashedPassword);
        $parent->recordDomainEvent(new ParentRegisteredEvent($parent->id));

        return $parent;
    }
}
