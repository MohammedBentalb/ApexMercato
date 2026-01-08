<?php


namespace Controllers\teams;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Render\View;

#[RouteController]
class TeamsController{

    public function __construct(private View $view) {}

    #[Route("teams", ["GET"])]
    public function index() {
        $this->view->render("main/teams.php");
    }
}