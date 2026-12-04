<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RegisterControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/register');

        self::assertResponseIsSuccessful();

        self::assertSelectorTextContains(
            'h1',
            'Please register on Gamehub'
        );

        self::assertSelectorExists("form");

        self::assertSelectorExists('input[name="userLastName"]');
        self::assertSelectorExists('input[name="userFirstName"]');
        self::assertSelectorExists('input[name="userEmail"]');
        self::assertSelectorExists('input[name="userPassword"]');

        
        self::assertSelectorTextContains('button[type="submit"]', "Create an account");
    }
}
