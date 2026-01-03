<?php

namespace Controllers\Players;

use Core\Attributes\Route;
use Core\Attributes\RouteController;

#[RouteController]
class PlayersController{
    #[Route("players", "GET")]
    public function index() {
        echo("hi there");
    }
}