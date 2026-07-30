<?php

require_once "controllers/GuestsController.php";

$guestsController = new GuestsController();

$router->get('/guests', [$guestsController, 'getAllGuests']);
$router->get('/guests/{id}', [$guestsController, 'getGuestById']);
$router->post('/guests', [$guestsController, 'createGuest']);
$router->put('/guests/{id}', [$guestsController, 'updateGuest']);
$router->delete('/guests/{id}', [$guestsController, 'deleteGuest']);
