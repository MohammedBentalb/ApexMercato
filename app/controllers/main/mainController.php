<?php

namespace Controllers\Main;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Render\View;
use Core\Services\SessionService;
use Repositories\UserRepository;

#[RouteController]
class MainController {

    public function __construct(private View $view) {}

    #[Route("/", ["GET"])]
    public function index() {
        $this->view->render("main/index.php");
    }
}