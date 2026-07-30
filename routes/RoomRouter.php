<?php

require_once "controllers/RoomController.php";

$roomController = new RoomController();

$router->get('/rooms', [$roomController, 'getAllRooms']);
$router->get('/rooms/available', [$roomController, 'getAvailableRooms']);
$router->get('/rooms/{id}', [$roomController, 'getRoomById']);
$router->post('/rooms', [$roomController, 'createRoom']);
$router->put('/rooms/{id}', [$roomController, 'updateRoom']);
$router->delete('/rooms/{id}', [$roomController, 'deleteRoom']);
