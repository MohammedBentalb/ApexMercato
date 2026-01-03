<?php

namespace Controllers\Contracts;

use Core\Attributes\Route;
use Core\Attributes\RouteController;

#[RouteController]
class ContractsController{
    #[Route("contracts", "GET")]
    public function index(){
        echo "hi contract";
    }
}