<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\Aggregate;

use App\Shared\Domain\Aggregate\AggregateRoot;
use App\Shared\Domain\Event\DomainEvent;
use PHPUnit\Framework\TestCase;

class AggregateRootTest extends TestCase
{
    public function testShouldReturnEmptyArrayWhenNoEventsRecorded(): void
    {
        //Given
        $aggregate = new class extends AggregateRoot {};

        //When
        $domainEvents = $aggregate->pullDomainEvents();

        //Then
        $this->assertEmpty($domainEvents);
    }


    public function testShouldReturnRecordedEvents(): void
    {
        //Given
        $aggregate = new class extends AggregateRoot {
            public function recordEvent(DomainEvent $event): void
            {
                $this->recordDomainEvent($event);
            }
        };
        $event = new class implements DomainEvent {};

        //When
        $aggregate->recordEvent($event);
        $events = $aggregate->pullDomainEvents();

        //Then
        $this->assertCount(1, $events);
        $this->assertSame($event, $events[0]);
    }

    public function testShouldClearEventsAfterPull(): void
    {
        //Given
        $aggregate = new class extends AggregateRoot {
            public function recordEvent(DomainEvent $event): void
            {
                $this->recordDomainEvent($event);
            }
        };
        $event = new class implements DomainEvent {};

        //When
        $aggregate->recordEvent($event);
        $aggregate->pullDomainEvents();
        $secondPull = $aggregate->pullDomainEvents();

        //Then
        $this->assertEmpty($secondPull);
    }

}
