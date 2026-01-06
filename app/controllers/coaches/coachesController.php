<?php

namespace Controllers\Coaches;

use Core\Attributes\Route;
use Core\Attributes\RouteController;

#[RouteController]
class CoachesController {
    
    #[Route("coaches", ["GET"], true, "ADMIN")]
    public function index() {
        echo("hi there");
    }
    
    #[Route("coaches/{id}", ["GET"], true, "ADMIN")]
    public function getCoach(int $id) {
        echo("coach $id is saying hi");
    }
}