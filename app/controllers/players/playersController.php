<?php

namespace Controllers\Players;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\AuthentificationService;
use Core\Services\SessionService;
use Error;
use Exception;
use Models\Contract;
use Models\Player;
use PDOException;
use Repositories\ContractRepository;
use Repositories\PlayerRepository;
use Repositories\TeamRepository;
use Repositories\TransactionRepository;

#[RouteController]
class PlayersController {
    public function __construct(private AuthentificationService $authService, private PlayerRepository $playerRepository, private View $view, private TransactionRepository $transactionRepository, private TeamRepository $teamRepository, private ContractRepository $contaractRepository) {}

    #[Route("players", ["GET"])]
    public function index() {
        $players = $this->playerRepository->findAll();
        $this->view->render("/main/players.php", ["players" => $players]);
    }
    
    #[Route("dashboard/players/create", ["GET", "POST"], true, ["ADMIN"])]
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

                $res = $this->transactionRepository->insertRoster($player, $playerContract);  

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
    #[Route("dashboard/players/edit/{id}", ["GET", "POST"], true, ["ADMIN"])]
    public function editPlayer(int $id, Request $request, Response $response, SessionService $session) {
        if($request->getRequestType() === "POST"){
            try{              
                $playerEmail = $request->getParam("player-email");
                $playerName = $request->getParam("player-name");
                $playerPosition = $request->getParam("player-position");
                $playerNationality = $request->getParam("player-nationality");
                $playerMarketValue = $request->getParam("player-market-value");

                $foundPlayer = $this->playerRepository->findById($id);  

                if(!$foundPlayer){
                    $session->setMessage("email-error", "No player found");
                    $response->header("/");
                    exit();
                }
                
                
                if(!$playerEmail){
                    $session->setMessage("player_edit_error", "player email in needed");
                    $response->header("/dashboard/players/edit/$id");
                    exit();
                }

                if(!$playerName){
                    $session->setMessage("player_edit_error", "player name is mandatory");
                    $response->header("/dashboard/players/edit/$id");
                    exit();
                }

                if(!$playerPosition){
                    $session->setMessage("player_edit_error", "player position in mandatory");
                    $response->header("/dashboard/players/edit/$id");
                    exit();
                }

                if(!$playerNationality){
                    $session->setMessage("player_edit_error", "Player nationality is mandatory");
                    $response->header("/dashboard/players/edit/$id");
                    exit();
                }

                if(!$playerMarketValue){
                    $session->setMessage("player_edit_error", "Market values in mandatory");
                    $response->header("/dashboard/players/edit/$id");
                    exit();
                }

                $foundPlayer = reset($foundPlayer);

                $foundPlayer->setName($playerName);
                $foundPlayer->setEmail($playerEmail);
                $foundPlayer->setNationality($playerNationality);
                $foundPlayer->setPosition($playerPosition);
                $foundPlayer->setMarketValue($playerMarketValue);    

                $res = $this->playerRepository->update($foundPlayer);

                if(!$res){
                    $session->setMessage("player_create_error", "Error happend try later");
                    $response->header("/dashboard/players/create");
                    exit();
                }        
                $response->header("/dashboard/players");
                exit();
            } catch( PDOException | Exception | Error $e){
                $session->setMessage("player_create_error", "Error happend try later");
                $response->header("/dashboard/players/edit/$id");
                exit();
            }
        }
        if($request->getRequestType() === "GET"){
            $player = $this->playerRepository->findById($id);
            if(!$player){
                    $session->setMessage("player_edit_error", "player not found");
                    $response->header("/");
                    exit();
            }    
            $player = reset($player);
            $options = [];
            $options["playerId"] = $player->getId(); 
            $options["playerName"] = $player->getName(); 
            $options["playerEmail"] = $player->getEmail(); 
            $options["playerNationality"] = $player->getNationality(); 
            $options["playerPosition"] = $player->getPosition(); 
            $options["playerMarketValue"] = $player->getMarketValue();
            $options["playerStartContract"] = $player->getContracts()->getStartDate();
            $options["playerSalary"] = $player->getContracts()->getSalary();
            $options["playerTeamId"] = $player->getContracts()->getTeamId();
            
            $error = $session->getMessage("player_edit_error");
            if($error) $options["error"] = $error;
            
            $teams = array_values($this->teamRepository->findAll());
            $options["teams"] = $teams;
            $options["editMode"] = true;
            $this->view->render("dashboard/create_player.php", $options);
        }
    }

    #[Route("dashboard/players", ["GET"], true, ["ADMIN", "JOURNALIST"])]
    public function showPlayers() {
        $players = array_values($this->playerRepository->findAll() ?? []);
        $nationalities = [];
        foreach($players as $player){
            if(!in_array($player->getNationality(), $nationalities)) $nationalities[] = $player->getNationality();
        }
        $options = [];
        $options["userRole"] = $this->authService->getUser()->getRole();
        $options['players'] = $players;
        $options['nationalities'] = $nationalities;
        $this->view->render("dashboard/players.php", $options);
    }

    #[Route("dashboard/players/delete/{id}", ["GET", "POST"], true, ["ADMIN"])]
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
}