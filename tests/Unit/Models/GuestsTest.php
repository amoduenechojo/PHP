<?php

use PHPUnit\Framework\TestCase;

class GuestsTest extends TestCase
{
    public function testGettersReturnConstructorValues()
    {
        $guest = new Guests(1, "Amodu Enechojo", "amodu@example.com", "08012345678");

        $this->assertEquals(1, $guest->getId());
        $this->assertEquals("Amodu Enechojo", $guest->getName());
        $this->assertEquals("amodu@example.com", $guest->getEmail());
        $this->assertEquals("08012345678", $guest->getPhoneNumber());
    }

    public function testSetPhoneNumberUpdatesState()
    {
        $guest = new Guests(1, "Amodu Enechojo", "amodu@example.com", "08012345678");

        $guest->setPhoneNumber("09098765432");

        $this->assertEquals("09098765432", $guest->getPhoneNumber());
    }
}
