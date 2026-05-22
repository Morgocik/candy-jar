<?php

declare(strict_types=1);

namespace App\Identity\Domain\Event;

use App\Identity\Domain\ValueObject\ParentId;
use App\Shared\Domain\Event\DomainEvent;

final readonly class ParentRegisteredEvent implements DomainEvent
{
    public function __construct(
        public ParentId $parentId,
    ) {}

}
