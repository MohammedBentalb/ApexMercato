<?php

namespace Controllers\Dashboard;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Error;
use Exception;
use Models\Coach;
use Models\Contract;
use Models\Player;
use PDOException;
use Repositories\CoacheRepository;
use Repositories\PlayerRepository;
use Repositories\TeamRepository;
use Repositories\TransactionRepository;

#[RouteController]
class DashboardController {
    public function __construct(private PlayerRepository $playerRepository, private CoacheRepository $coachRepository, private TeamRepository $teamRepository, private TransactionRepository $transactionRepository, private View $view) {}

    #[Route("dashboard", ["GET"], true, "ADMIN")]
    public function index() {
        $this->view->render("/dashboard/dashboard.php");
    }
    
    #[Route("dashboard/players", ["GET"], true, "ADMIN")]
    public function showPlayers() {
        $players = array_values($this->playerRepository->findAll());
        $this->view->render("dashboard/players.php", ["players" => $players]);
    }
    
    #[Route("dashboard/coaches", ["GET"], true, "ADMIN")]
    public function showCoaches() {
        $coaches = array_values($this->coachRepository->findAll());
        $this->view->render("dashboard/coaches.php", ["coaches" => $coaches]);
    }

    #[Route("dashboard/teams", ["GET"], true, "ADMIN")]
    public function showTeams() {
        $teams = array_values($this->teamRepository->findAll());
        $this->view->render("dashboard/teams.php", ["teams" => $teams]);
    }

    #[Route("dashboard/contracts", ["GET"], true, "ADMIN")]
    public function showContracts() {
        $teams = array_values($this->teamRepository->findAll());
        $this->view->render("dashboard/teams.php", ["teams" => $teams]);
    }

    #[Route("dashboard/players/create", ["GET", "POST"], true, "ADMIN")]
    public function createPlayer(Request $request, Response $response, SessionService $session) {
        if($request->getRequestType() === "POST"){
            try{
                $player = new Player();
                $playerContract  = new Contract();              
                $email = $request->getParam("player-email");
                $player->setEmail($request->getParam("player-email"));
                $player->setName($request->getParam("player-name"));
                $player->setNationality($request->getParam("player-nationality"));
                $player->setPosition($request->getParam("player-position"));
                $player->setMarketValue($request->getParam("player-market-value"));             
                $foundPlayer = $this->playerRepository->findByEmail($email);            
                if($foundPlayer){
                    $session->setMessage("email-error", "Email Taken");
                    $response->header("/dashboard/players/create");
                    exit();
                }      
                $playerContract->setSalary($request->getParam("player-salary"));
                $playerContract->setTeamId($request->getParam("player-team-id"));
                $playerContract->setStartDate($request->getParam("player-start-date"));
                $playerContract->setEndDate($request->getParam("player-end-date") ?? null);
                $res = $this->transactionRepository->insertPlayer($player, $playerContract);            
                if(!$res){
                    $session->setMessage("player_create_error", "Error happend try later");
                    $response->header("/dashboard/players/create");
                    exit();
                }        
                $response->header("/dashboard/players");
                exit();
            } catch( PDOException | Exception | Error $e){
                $session->setMessage("player_create_error", "Error happend try later");
                $response->header("/dashboard/players/create");
                exit();
            }
        }
        if($request->getRequestType() === "GET"){
            $options = [];
            $error = $session->getMessage("player_create_error");
            $error && $options["error"] = $error;
            
            $teams = array_values($this->teamRepository->findAll());
            $options["teams"] = $teams;
            $this->view->render("dashboard/create_player.php", $options);
        }
    }

    #[Route("dashboard/players/delete/{id}", ["GET", "POST"], true, "ADMIN")]
    public function deletePlayer(int $id, Request $request, Response $response, SessionService $session) {
        if($request->getRequestType() === "GET"){
            $foundPlayer = $this->playerRepository->findById($id);
            if(!$foundPlayer){
                $session->setMessage("player_delete_error", "Error happend try later");
                $response->header("/dashboard/coaches");
                exit();
            }
            $res = $this->playerRepository->delete($id);
            if($res){
                $response->header($request->getPreviousPath());
                exit();
            }
        }
    }

    #[Route("dashboard/coaches/create", ["GET"], true, "ADMIN")]
    public function createCoache(Request $request, Response $response ,SessionService $session) {
         if($request->getRequestType() === "POST"){
            try{
                $coach = new Coach();
                $coach->setName($request->getParam("coach-name"));
                $coach->setEmail($request->getParam("coach-email"));
                $coach->setNationality($request->getParam("coach-nationality"));
                
                $res = $this->coachRepository->create($coach);
                
                if(!$res){
                    $session->setMessage("coach_create_error", "Error happend try later");
                    $response->header("/dashboard/coaches/create");
                    exit();
                }
                
                $response->header("/dashboard/coaches");
                exit();
            }catch(Exception | Error | PDOException $e){
                $session->setMessage("player_create_error", "Error happend try later");
                $response->header("/dashboard/players/create");
                exit();
            }
        }
        $this->view->render("dashboard/create_coach.php");
    }

    public function deleteCoach(int $id, Request $request, Response $response, SessionService $session) {
        if($request->getRequestType() === "GET"){
            $foundCoach = $this->coachRepository->findById($id);
            if(!$foundCoach){
                $session->setMessage("coach_delete_error", "Error happend try later");
                $response->header("/dashboard/coaches");
                exit();
            }
            $res = $this->coachRepository->delete($id);
            if($res){
                $response->header($request->getPreviousPath());
                exit();
            }
        }
    }
}