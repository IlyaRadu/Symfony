<?php

namespace App\Tests\Unit;

use App\Entity\Formation;
use PHPUnit\Framework\TestCase;

class FormationTest extends TestCase
{
    public function testPublishedAtStringFormatsDate(): void
    {
        $formation = new Formation();
        $date = new \DateTimeImmutable('2024-05-12');
        $formation->setPublishedAt($date);

        self::assertSame('12/05/2024', $formation->getPublishedAtString());
    }

    public function testPublishedAtStringEmptyWhenNull(): void
    {
        $formation = new Formation();

        self::assertSame('', $formation->getPublishedAtString());
    }
}
