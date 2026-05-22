<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Domain\Model;

use App\Identity\Domain\Event\ParentRegisteredEvent;
use App\Identity\Domain\Model\ParentUser;
use App\Identity\Domain\ValueObject\Email;
use App\Identity\Domain\ValueObject\HashedPassword;
use App\Identity\Domain\ValueObject\ParentId;
use App\Shared\Domain\ValueObject\Name;
use PHPUnit\Framework\TestCase;

class ParentUserTest extends TestCase
{
    public function testRegisterShouldCreateParentAndRecordEvent(): void
    {
        //Given
        $email = Email::fromString('jondoe@gmail.com');
        $hashedPassword = HashedPassword::fromHash('$2y$12$lrUHsetOitdc6td.tEgtEeuoBb5/hgjPHM/1OSIyDnc8.4YTGIODG');
        $name = Name::fromString('Jon Doe');

        //When
        $parent = ParentUser::register($email, $hashedPassword, $name);
        $events = $parent->pullDomainEvents();

        //Then
        $this->assertSame('jondoe@gmail.com', $parent->email->value);
        $this->assertSame('Jon Doe', $parent->name->value);
        $this->assertInstanceOf(ParentId::class, $parent->id);

        $this->assertCount(1, $events);
        $this->assertInstanceOf(ParentRegisteredEvent::class, $events[0]);
    }
}
