<?php

namespace Controllers\Main;

use Core\Attributes\Route;
use Core\Attributes\RouteController;

#[RouteController]
class MainController{
    #[Route("/", "GET")]
    public function index() {
        echo "hi there";
    }
}