<?php

use PHPUnit\Framework\TestCase;

class RoomControllerTest extends TestCase
{
    private $service;
    private $controller;

    protected function setUp(): void
    {
        $this->service = $this->createMock(RoomService::class);
        $this->controller = new RoomController($this->service);
    }

    private function capture(callable $action): array
    {
        ob_start();
        $action();
        $body = json_decode(ob_get_clean(), true);

        return [$body, http_response_code()];
    }

    public function testGetAllRoomsRespondsWithTwoHundredAndTheRoomList()
    {
        $this->service->method('getAllRooms')->willReturn([['id' => 1], ['id' => 2]]);

        [$body, $status] = $this->capture(fn () => $this->controller->getAllRooms());

        $this->assertEquals(200, $status);
        $this->assertCount(2, $body['data']);
    }

    public function testGetAvailableRoomsRespondsWithTwoHundred()
    {
        $this->service->method('getAvailableRooms')->willReturn([['id' => 1, 'status' => 'available']]);

        [$body, $status] = $this->capture(fn () => $this->controller->getAvailableRooms());

        $this->assertEquals(200, $status);
        $this->assertCount(1, $body['data']);
    }

    public function testGetRoomByIdRespondsWithFourOhFourWhenMissing()
    {
        $this->service->method('getRoomById')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->getRoomById(999));

        $this->assertEquals(404, $status);
    }

    public function testCreateRoomRespondsWithFourHundredOnValidationFailure()
    {
        $this->service->method('createRoom')
            ->willThrowException(new ValidationException('Room price must be a positive number.'));

        [$body, $status] = $this->capture(fn () => $this->controller->createRoom());

        $this->assertEquals(400, $status);
        $this->assertEquals('Room price must be a positive number.', $body['message']);
    }

    public function testUpdateRoomRespondsWithFourOhFourWhenRoomDoesNotExist()
    {
        $this->service->method('roomExists')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->updateRoom(999));

        $this->assertEquals(404, $status);
    }

    public function testDeleteRoomRespondsWithTwoHundredOnSuccess()
    {
        $this->service->method('roomExists')->willReturn(true);
        $this->service->expects($this->once())->method('deleteRoom')->with(1)->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->deleteRoom(1));

        $this->assertEquals(200, $status);
        $this->assertTrue($body['success']);
    }
}
