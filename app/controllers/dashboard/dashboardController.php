<?php

namespace Controllers\Dashboard;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Render\View;
use Models\playerContract;
use Repositories\PlayerRepository;

#[RouteController]
class DashboardController {
    public function __construct(private Request $request, private PlayerRepository $playerRepository, private playerContract $PlayerContract) {}

    #[Route("dashboard", ["GET"])]
    public function index() {
        $players = $this->playerRepository->findAll();
        View::render("/dashboard/dashboard.php");
    }
    
    #[Route("dashboard/roster", ["GET"])]
    public function Roster() {
        View::render("dashboard/roster.php");
    }
}