<?php

require_once "controllers/ReservationController.php";

$reservationController = new ReservationController();

$router->get('/reservations', [$reservationController, 'getAllReservations']);
$router->get('/reservations/{id}', [$reservationController, 'getReservationById']);
$router->post('/reservations', [$reservationController, 'createReservation']);
$router->put('/reservations/{id}', [$reservationController, 'updateReservation']);
$router->patch('/reservations/{id}/confirm', [$reservationController, 'confirmReservation']);
$router->patch('/reservations/{id}/cancel', [$reservationController, 'cancelReservation']);
$router->delete('/reservations/{id}', [$reservationController, 'deleteReservation']);
