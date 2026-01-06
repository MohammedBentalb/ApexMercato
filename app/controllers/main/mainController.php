<?php

namespace Controllers\Main;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Render\View;
use Core\Services\SessionService;
use Repositories\UserRepository;

#[RouteController]
class MainController {

    public function __construct() {}

    #[Route("/", ["GET"])]
    public function index() {
        View::render("main/index.php");
    }
}