<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class CguPageTest extends WebTestCase
{
    public function testCguPageIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cgu');

        self::assertResponseIsSuccessful();
    }
}
