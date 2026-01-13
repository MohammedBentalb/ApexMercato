<?php


namespace Controllers\teams;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Models\Team;
use Repositories\TeamRepository;

#[RouteController]
class TeamsController{

    public function __construct(private View $view, private TeamRepository $teamRepository, private SessionService $session) {}

    #[Route("teams", ["GET"])]
    public function index() {
        $teams = array_values($this->teamRepository->findAll() ?? []);
        $this->view->render("main/teams.php", ["teams" => $teams]);
    }

    #[Route("dashboard/teams", ["GET"], true, ["ADMIN", "JOURNALIST"])]
    public function showTeams() {
        $teams = array_values($this->teamRepository->findAll());
        $this->view->render("dashboard/teams.php", ["teams" => $teams]);
    }

    #[Route("dashboard/teams/create", ["GET", "POST"], true, ["ADMIN"])]
    public function createTeam(Request $request, Response $response){
        if($request->getRequestType() === "POST"){
            $teamName = trim($request->getParam("team-name"));
            $teamManager = trim($request->getParam("team-manager"));
            $teamBudget = trim($request->getParam("team-budget"));

            var_dump($teamName);
            var_dump($teamManager);
            var_dump($teamBudget);
            
            if(!$teamName){
                $this->session->setMessage("team_create_error", "Name is required");
                $response->header("/dashboard/teams/create");
                exit();
            }
            
            if(!$teamManager){
                $this->session->setMessage("team_create_error", "Manager is required");
                $response->header("/dashboard/teams/create");
                exit();
            }
            
            if(!$teamBudget){
                $this->session->setMessage("team_create_error", " Budget is required");
                $response->header("/dashboard/teams/create");
                exit();
            }

            $team = new Team();
            $team->setBudget($teamBudget);
            $team->setmanager($teamManager);
            $team->setName($teamName);
            
            $res = $this->teamRepository->create($team);
            
            if(!$res){
                $this->session->setMessage("team_create_error", "Error!, try again later");
                $response->header("/dashboard/teams/create");
                exit();
            }
            $response->header("/dashboard/teams");
        }

        if($request->getRequestType() === "GET"){
                $error = $this->session->getMessage('team_create_error');
                if($error) $options['error'] = $error;
                $options = [];
                $this->view->render("/dashboard/create_team.php", $options);
        }

    }
    
    #[Route("dashboard/teams/delete/{id}", ["GET", "POST"], true, ["ADMIN"])]
    public function deleteTeam(int $id, Request $request, Response $response, SessionService $session) {
        if($request->getRequestType() === "GET"){
            $foundTeam = $this->teamRepository->findById($id);
            if(!$foundTeam){
                $session->setMessage("player_delete_error", "Error happend try later");
                $response->header("/dashboard/coaches");
                exit();
            }
            $res = $this->teamRepository->delete($id);
            if($res){
                $response->header($request->getPreviousPath());
                exit();
            }
        }
    } 

    #[Route("dashboard/teams/edit/{id}", ["GET", "POST"], true, ["ADMIN"])]
    public function editTeam(int $id, Request $request, Response $response){
        if($request->getRequestType() === "POST"){
            
            $teamName = trim($request->getParam("team-name"));
            $teamManager = trim($request->getParam("team-manager"));
            $teamBudget = trim($request->getParam("team-budget"));

            if(!$teamName){
                $this->session->setMessage("team_edit_error", "Name is required");
                $response->header("/dashboard/teams/edit/$id");
                exit();
            }
            
            if(!$teamManager){
                $this->session->setMessage("team_edit_error", "Manager is required");
                $response->header("/dashboard/teams/edit/$id");
                exit();
            }
            
            if(!$teamBudget){
                $this->session->setMessage("team_edit_error", " Budget is required");
                $response->header("/dashboard/teams/edit/$id");
                exit();
            }

            $foundTeam = $this->teamRepository->findById($id);
            
            if(!$foundTeam){
                $response->header("/");
                exit();
            }

            $foundTeam = reset($foundTeam);
            $foundTeam->setName($teamName);
            $foundTeam->setManager($teamManager);
            $foundTeam->setBudget($teamBudget);

            $res = $this->teamRepository->update($foundTeam);

            // if(!$res){
            //     $this->session->setMessage("team_edit_error", "Error try again later");
            //     $response->header("/dashboard/teams/edit/$id");
            //     exit();
            // }

            // $response->header("/dashboard/teams");
            // exit();
        }


        if($request->getRequestType() === "GET"){
            $foundTeam = $this->teamRepository->findById($id);
            if(!$foundTeam){
                $response->header("/");
                exit();
            }
            $error = $this->session->getMessage("error_edit_error");
            $foundTeam = reset($foundTeam);
            $options['editMode'] = true;
            $options['teamId'] = $foundTeam->getId();
            $options['teamName'] = $foundTeam->getName();
            $options['teamManager'] = $foundTeam->getManager();
            $options['teamBudget'] = $foundTeam->getBudget();
            if($error) $options['error'] = $error;

            $this->view->render("dashboard/create_team.php", $options);
        }
    }

}