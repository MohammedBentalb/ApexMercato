<?php

namespace Controllers\Contracts;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;

#[RouteController]
class ContractsController{
    #[Route("contracts", ["GET"])]
    public function index(Request $request){
        var_dump($request);
        echo "hi contract";
    }
}