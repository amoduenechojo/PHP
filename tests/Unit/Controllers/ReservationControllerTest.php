<?php

use PHPUnit\Framework\TestCase;

class ReservationControllerTest extends TestCase
{
    private $service;
    private $controller;

    protected function setUp(): void
    {
        $this->service = $this->createMock(ReservationServices::class);
        $this->controller = new ReservationController($this->service);
    }

    private function capture(callable $action): array
    {
        ob_start();
        $action();
        $body = json_decode(ob_get_clean(), true);

        return [$body, http_response_code()];
    }

    public function testGetAllReservationsRespondsWithTwoHundred()
    {
        $this->service->method('getAllReservations')->willReturn([['id' => 1]]);

        [$body, $status] = $this->capture(fn () => $this->controller->getAllReservations());

        $this->assertEquals(200, $status);
        $this->assertCount(1, $body['data']);
    }

    public function testGetReservationByIdRespondsWithFourOhFourWhenMissing()
    {
        $this->service->method('getReservationById')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->getReservationById(999));

        $this->assertEquals(404, $status);
    }

    public function testCreateReservationRespondsWithTwoOhOneOnSuccess()
    {
        $this->service->method('createReservation')->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->createReservation());

        $this->assertEquals(201, $status);
        $this->assertTrue($body['success']);
    }

    public function testCreateReservationRespondsWithFourHundredWhenTheRoomIsAlreadyBooked()
    {
        $this->service->method('createReservation')
            ->willThrowException(new ValidationException('Room is already booked for the selected dates.'));

        [$body, $status] = $this->capture(fn () => $this->controller->createReservation());

        $this->assertEquals(400, $status);
        $this->assertEquals('Room is already booked for the selected dates.', $body['message']);
    }

    public function testConfirmReservationRespondsWithFourOhFourWhenMissing()
    {
        $this->service->method('getReservationById')->willReturn(false);
        $this->service->expects($this->never())->method('confirmReservation');

        [$body, $status] = $this->capture(fn () => $this->controller->confirmReservation(999));

        $this->assertEquals(404, $status);
    }

    public function testConfirmReservationRespondsWithTwoHundredOnSuccess()
    {
        $this->service->method('getReservationById')->willReturn(['id' => 1]);
        $this->service->expects($this->once())->method('confirmReservation')->with(1)->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->confirmReservation(1));

        $this->assertEquals(200, $status);
        $this->assertTrue($body['success']);
    }

    public function testCancelReservationRespondsWithTwoHundredOnSuccess()
    {
        $this->service->method('getReservationById')->willReturn(['id' => 1]);
        $this->service->expects($this->once())->method('cancelReservation')->with(1)->willReturn(true);

        [$body, $status] = $this->capture(fn () => $this->controller->cancelReservation(1));

        $this->assertEquals(200, $status);
        $this->assertTrue($body['success']);
    }

    public function testDeleteReservationRespondsWithFourOhFourWhenMissing()
    {
        $this->service->method('getReservationById')->willReturn(false);

        [$body, $status] = $this->capture(fn () => $this->controller->deleteReservation(999));

        $this->assertEquals(404, $status);
    }
}
