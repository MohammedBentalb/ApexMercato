<?php

namespace Controllers\Players;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Render\View;
use Models\Player;
use Repositories\PlayerRepository;

#[RouteController]
class PlayersController {
    public function __construct(private Request $request, private PlayerRepository $playerRepository, private View $view) {}

    #[Route("players", ["GET"])]
    public function index() {
        $players = $this->playerRepository->findAll();
        $this->view->render("/main/players.php");
    }
    

    #[Route("players/create", ["GET"])]
    public function create() {
        if($this->request->getRequestType() === "GET"){
        }

        if($this->request->getRequestType() === "POST"){

            $palyerName = $this->request->getParam("player-name");
            $palyerNationality = $this->request->getParam("player-nationality");
            $palyerSalary = $this->request->getParam("player-salary");
            $palyerSalary = $this->request->getParam("player-salary");

            $player = new Player();
        }
    }
}