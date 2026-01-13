<?php

namespace Controllers\Dashboard;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Models\Contract;
use Models\Transfer;
use Repositories\CoacheRepository;
use Repositories\PlayerRepository;
use Repositories\TeamRepository;
use Repositories\TransactionRepository;
use Repositories\TransferRepository;

#[RouteController]
class DashboardController {
    public function __construct(private View $view, private SessionService $session, private TransferRepository $transferRepository, private TeamRepository $teamRepository, private PlayerRepository $playerRepository, private CoacheRepository $coachRepository, private TransactionRepository $transactionRepository) {}

    #[Route("dashboard", ["GET"], true, ["ADMIN", "JOURNALIST"])]
    public function index() {
        $this->view->render("/dashboard/dashboard.php");
    }

    #[Route("dashboard/transfers", ["GET"], true, ["ADMIN", "JOURNALIST"])]
    public function ahowTransfer(){
        $transfers = array_values($this->transferRepository->findAll() ?? []);
        $options["transfers"] = $transfers;
        $this->view->render("dashboard/transfer.php", $options);
    }

    #[Route("dashboard/transfers/create/{id}", ["GET", "POST"], true, ["ADMIN"])]
    public function createTransfer(int $id, Request $request, Response $response){
        if($request->getRequestType() === "POST"){                
            var_dump("fff");
            $newTeamId = $request->getParam("team-arrival-id");
            $transferStatus = $request->getParam("transfer-status");
            $transferAmount = $request->getParam("roster-amuont");
            $newSalary = $request->getParam("roster-salary");
            $startDate = $request->getParam("roster-start-date");
            $endDate = $request->getParam("roster-end-date");

            $roster = $this->playerRepository->findById($id) ?? $this->coachRepository->findById($id);

            if (!$roster) {
                $this->session->setMessage("transfer_create_error", "Player not found");
                $response->header("/dashboard/players");
                exit();
            }
            $roster = reset($roster);
            $oldContract = $roster->getContracts();

            $oldTeam = $oldContract ? $this->teamRepository->findById($oldContract->getTeamId()) : null;
            if($oldTeam) $oldTeam = reset($oldTeam);
            $newTeam = $this->teamRepository->findById($newTeamId);
            if (!$newTeam) {
                $this->session->setMessage("transfer_create_error", "Arrival teams is not found");
                $response->header("/dashboard/players");
                exit();
            }
            $newTeam = reset($newTeam);
            $newContract = new Contract();
            $newContract->setSalary($newSalary);
            $newContract->setStartDate($startDate);
            $newContract->setTeamId($newTeamId);
            $newContract->setEndDate($endDate ?? null);

            $transfer = new Transfer();

            $transfer->setAmount($transferAmount);
            $transfer->setPlayerId($id);
            $transfer->setArrivalTeamId($newTeamId);
            $transfer->setDepartureTeamId($roster->getContracts()?->getTeamId() ?? null);
            $transfer->setStatus($transferStatus);

            if($newTeam->getBudget() - $transferAmount < 0) {
                $this->session->setMessage("transfer_create_error", "Transfer failed not enaugh bydget");
                $response->header("/dashboard/transfers/create/$id");
                exit();
            }

            $newTeam->setBudget($newTeam->getBudget() - $transferAmount);
            $res = $this->transactionRepository->transferRoster($roster, $newContract, $newTeam, $oldTeam, $transfer);
            if (!$res) {
                $this->session->setMessage("transfer_create_error", "Transfer failed");
                $response->header("/dashboard/transfers/create/$id");
                exit();
            }

            $response->header("/dashboard/players");
            exit();
        }

        if($request->getRequestType() === "GET"){
            $player = $this->playerRepository->findById($id);
            if(!$player){
                $this->session->setMessage("transfer_create_error", "can't find player");
                $response->header("/");
                exit();
            }
            $player = reset($player);
            $teams = array_values($this->teamRepository->findAll() ?? []);
            $teams = array_filter($teams, fn($t) => $t->getId() !== $player->getContracts()?->getTeamId());
            $error = $this->session->getMessage("transfer_create_error");
            if($error) $options['error'] = $error;
            $options["teams"] = $teams;
            $options['player'] = $player;
            $this->view->render("dashboard/create_transfer.php", $options);
        }
    }
}