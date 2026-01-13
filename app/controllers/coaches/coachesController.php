<?php

namespace Controllers\Coaches;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Exception;
use Models\Coach;
use Models\Contract;
use PDOException;
use Repositories\CoacheRepository;
use Repositories\TeamRepository;
use Repositories\TransactionRepository;

#[RouteController]
class CoachesController {

    public function __construct(private CoacheRepository $coachRepository, private TeamRepository $teamRepository, private View $view, private TransactionRepository $transactionRepository) {}

    #[Route("coaches", ["GET"],)]
    public function index(){
        $coaches = array_values($this->coachRepository->findAll() ?? []);
        $this->view->render("main/coaches.php", ["coaches" => $coaches]);
    }

    #[Route("dashboard/coaches/create", ["GET", "POST"], true, ["ADMIN"])]
    public function createCoach(Request $request, Response $response ,SessionService $session) {
        if($request->getRequestType() === "POST"){
            try{
                $coach = new Coach();
                $coachContract  = new Contract();          

                $email = $request->getParam("coach-email");
                $coach->setEmail($request->getParam("coach-email"));
                $coach->setName($request->getParam("coach-name"));
                $coach->setNationality($request->getParam("coach-nationality"));

                $foundcoach = $this->coachRepository->findByEmail($email);     

                if($foundcoach){
                    $session->setMessage("email-error", "Email Taken");
                    $response->header("/dashboard/coachs/create");
                    exit();
                }      
                $teamId = $request->getParam("coach-team-id");
                
                if($teamId === "no-team" || $teamId == 0){
                    $session->setMessage("coach_create_error", "team is mandatory");
                    $response->header("/dashboard/coaches/create");
                    exit();
                }
                
                $coachContract->setSalary($request->getParam("coach-salary"));
                $coachContract->setTeamId($teamId);
                $coachContract->setStartDate($request->getParam("coach-start-date"));
                $coachContract->setEndDate($request->getParam("coach-end-date") ?? null);
                
                $res = $this->transactionRepository->insertRoster($coach, $coachContract);  

                if(!$res){
                    $session->setMessage("coach_create_error", "Error happend try later");
                    $response->header("/dashboard/coaches/create");
                    exit();
                }        
                $response->header("/dashboard/coaches");
                exit();
            } catch(PDOException | Exception $e){
                
                $session->setMessage("coach_create_error", "Error happend try later");
                $response->header("/dashboard/coaches/create");
                exit();
            }
 
        }
        if($request->getRequestType() === "GET"){
            $options = [];
            $error = $session->getMessage("coach_create_error");
            $error && $options["error"] = $error;
            $options["teams"] = array_values($this->teamRepository->findAll());
            $this->view->render("dashboard/create_coach.php", $options);
        }
    }
    #[Route("dashboard/coaches/edit/{id}", ["GET", "POST"], true, ["ADMIN"])]
    public function editCoach(int $id, Request $request, Response $response ,SessionService $session) {
        if($request->getRequestType() === "POST"){
            try{
                $coach = $this->coachRepository->findById($id);

                if(!$coach){
                    $session->setMessage("coach_edit_error", "whwre are you headding???");
                    $response->header("/");
                    exit();
                }
                
                $coach = reset($coach);

                $email = trim($request->getParam("coach-email"));
                $nationality = trim($request->getParam("coach-nationality"));
                $name = trim($request->getParam("coach-name"));

                if(!$email){
                    $session->setMessage("coach_edit_error", "Email is required");
                    $response->header("/dashboard/coaches/edit/$id");
                    exit();
                }

                if(!$name){
                    $session->setMessage("coach_edit_error", "name is required");
                    $response->header("/dashboard/coaches/edit/$id");
                    exit();
                }      

                if(!$nationality){
                    $session->setMessage("coach_edit_error", "nationality is required");
                    $response->header("/dashboard/coaches/edit/$id");
                    exit();
                }                      
                
                $coach->setName($name);
                $coach->setEmail($email);
                $coach->setNationality($nationality);

                $res = $this->coachRepository->update($coach);  

                if(!$res){
                    $session->setMessage("coach_create_error", "Error happend try later");
                    $response->header("/dashboard/coaches/create");
                    exit();
                }        
                $response->header("/dashboard/coaches");
                exit();
            } catch(PDOException | Exception $e){
                $session->setMessage("coach_create_error", "Error happend try later");
                $response->header("/dashboard/coaches/create");
                exit();
            }
 
        }
        if($request->getRequestType() === "GET"){
            $coach = $this->coachRepository->findById($id);
            if(!$coach){
                $session->setMessage("coach_create_error", "What are you tryinh to access");
                $response->header("/");
                exit();
            }
            $options = [];
            $error = $session->getMessage("coach_create_error");
            $error && $options["error"] = $error;
            $options["coach"] = reset($coach); 
            $options["editMode"] = true; 
            $this->view->render("dashboard/create_coach.php", $options);
        }
    }
    
    #[Route("dashboard/coaches/delete/{id}", ["GET", "POST"], true, ["ADMIN"])]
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

    #[Route("dashboard/coaches", ["GET"], true, ["ADMIN", "JOURNALIST"])]
    public function showCoaches() {
        $coaches = array_values($this->coachRepository->findAll() ?? []);
        $nationalities = [];
        foreach($coaches as $coach){
            if(!in_array($coach->getNationality(), $nationalities)) $nationalities[] = $coach->getNationality();
        }
        $options = [];
        $options['coaches'] = $coaches;
        $options['nationalities'] = $nationalities;
        $this->view->render("dashboard/coaches.php", $options);
    }
}