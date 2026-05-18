<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Domain\ValueObject;

use App\Identity\Domain\ValueObject\ParentId;
use PHPUnit\Framework\TestCase;

class ParentIdTest extends TestCase
{
    public function testGenerateShouldReturnConcreteParentIdType(): void
    {
        //Given


        //When
        $id = ParentId::generate();

        //Then
        $this->assertInstanceOf(ParentId::class, $id);
    }
}
