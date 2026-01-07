<?php


namespace Controllers\teams;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Render\View;

#[RouteController]
class TeamsController{
    #[Route("teams", ["GET"])]
    public function index() {
        View::render("main/teams.php");
    }
}