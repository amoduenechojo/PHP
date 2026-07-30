<?php

use PHPUnit\Framework\TestCase;

class GuestsControllerTest extends TestCase
{
    private $service;
    private $controller;

    protected function setUp(): void
    {
        $this->service = $this->createMock(GuestService::class);
        $this->controller = new GuestsController($this->service);
    }

    private function capture(callable $action): array
    {
        ob_start();
        $action();
        $body = json_decode(ob_get_clean(), true);

        return [$body, http_response_code()];
    }

    public function testGetAllGuestsRespondsWithTwoHundredAndTheGuestList()
    {
        $this->service->method('getAllGuests')->willReturn([['id' => 1]]);

        [$body, $status] = $this->capture(fn () => $this->controller->getAllGuests());

        $this->assertEquals(200, $status);
        $this->assertTrue($body['success']);
        $this->assertCount(1, $body['data']);
    }

    public function testGetGuestByIdRespondsWithFourOhFourWhenMissing()
    {
        $this->service->method('getGuestById')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->getGuestById(999));

        $this->assertEquals(404, $status);
        $this->assertFalse($body['success']);
    }

    public function testCreateGuestRespondsWithTwoOhOneOnSuccess()
    {
        $this->service->method('createGuest')->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->createGuest());

        $this->assertEquals(201, $status);
        $this->assertTrue($body['success']);
    }

    public function testCreateGuestRespondsWithFourHundredOnValidationFailure()
    {
        $this->service->method('createGuest')
            ->willThrowException(new ValidationException('A valid guest email is required.'));

        [$body, $status] = $this->capture(fn () => $this->controller->createGuest());

        $this->assertEquals(400, $status);
        $this->assertFalse($body['success']);
        $this->assertEquals('A valid guest email is required.', $body['message']);
    }

    public function testCreateGuestRespondsWithFiveHundredOnADatabaseFailure()
    {
        $this->service->method('createGuest')
            ->willThrowException(new PDOException('connection refused'));

        [$body, $status] = $this->capture(fn () => $this->controller->createGuest());

        $this->assertEquals(500, $status);
        $this->assertFalse($body['success']);
    }

    public function testUpdateGuestRespondsWithFourOhFourWhenGuestDoesNotExist()
    {
        $this->service->method('getGuestById')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->updateGuest(999));

        $this->assertEquals(404, $status);
        $this->assertFalse($body['success']);
    }

    public function testDeleteGuestRespondsWithTwoHundredOnSuccess()
    {
        $this->service->method('getGuestById')->willReturn(['id' => 1]);
        $this->service->expects($this->once())->method('deleteGuest')->with(1)->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->deleteGuest(1));

        $this->assertEquals(200, $status);
        $this->assertTrue($body['success']);
    }
}
