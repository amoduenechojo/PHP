<?php

require_once "routes/Router.php";

$router = new Router();

require_once "routes/GuestsRouter.php";
require_once "routes/RoomRouter.php";
require_once "routes/ReservationRouter.php";

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
