<?php


namespace Controllers\teams;

use Core\Attributes\Route;
use Core\Attributes\RouteController;

#[RouteController]
class TeamsController{
    #[Route("contracts", ["GET"], true, "ADMIN")]
    public function index() {
        echo "hi teams";
    }
}