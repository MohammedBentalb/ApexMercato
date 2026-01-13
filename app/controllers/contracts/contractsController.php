<?php

namespace Controllers\Contracts;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Repositories\CoacheRepository;
use Repositories\ContractRepository;
use Repositories\PlayerRepository;
use Repositories\TeamRepository;

#[RouteController]
class ContractsController{
    public function __construct(private View $view, private ContractRepository $contractRepository, private PlayerRepository $playerRepository, private TeamRepository $teamRepository, private CoacheRepository $coachRepository) {}
    
    #[Route("contracts", ["GET"])]
    public function index(Request $request){
        var_dump($request);
        echo "hi contract";
    }

    #[Route("dashboard/contracts", ["GET"], true, ["ADMIN"])]
    public function showContracts() {
        $contracts = array_values($this->contractRepository->findAll() ?? []);
        foreach($contracts as $contract){
            $roster = $contract->getPlayerId() ? array_values($this->playerRepository->findById($contract->getPlayerId() ?? []))[0] : array_values($this->coachRepository->findById($contract->getCoachiD() ))[0];
            $contract->setRoster($roster->getName());
        }
        $this->view->render("dashboard/contracts.php", ["contracts" => $contracts]);
    }

    #[Route("dashboard/contracts/edit/{id}", ["GET", "POST"], true, ["ADMIN", "JOURNALIST"])]
    public function editContract(int $id,  Request $request, Response $response, SessionService $session){
        if($request->getRequestType() === "POST"){ 
            $contract = $this->contractRepository->findById($id);
            
            if(!$contract){
                $session->setMessage("contract_edit_error", "that is not okay, where are you heading ?????");
                $response->header("/");
                exit();
            }
            $contract = reset($contract);

            $teamId = trim($request->getParam("roster-team-id"));
            $salary = trim($request->getParam("roster-salary"));
            $endDate = trim($request->getParam("roster-end-date"));
            $StartDate = trim($request->getParam("roster-start-date"));
        
            if(!$teamId){
                $session->setMessage("contract_edit_error", "team must be provided");
                $response->header("/dashboard/contracts/edit/$id");
                exit();
            }
            
            if(!$salary){
                $session->setMessage("contract_edit_error", "Salary must be provided");
                $response->header("/dashboard/contracts/edit/$id");
                exit();
            }
            
            if(!$StartDate){
                $session->setMessage("contract_edit_error", "contract start dale must be provided");
                $response->header("/dashboard/contracts/edit/$id");
                exit();
            }

            $contract->setTeamId($teamId);
            $contract->setSalary($salary);
            $contract->setEndDate($endDate);
            $contract->setStartDate($StartDate);

            $res = $this->contractRepository->update($contract);

            if($res){
                $response->header('/dashboard/contracts');
                exit();
            }

            $session->setMessage("contract_edit_error", "something went wrong try again later");
            $response->header("/dashboard/contracts/edit/$id");
            exit();
        }

        if($request->getRequestType() === "GET"){ 
        $contract = $this->contractRepository->findById($id);
         $teams = array_values($this->teamRepository->findAll() ?? []);
        if(!$contract){
            $response->header("/");
            exit();
        }
        $error = $session->getMessage("contract_edit_error");
        $options['contract'] = reset($contract);
        $options['teams'] = $teams;
        if($error) $options['error'] = $error;
        $this->view->render("dashboard/edit_contract.php", $options);
        }
    }

}