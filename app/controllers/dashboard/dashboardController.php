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
use Repositories\ContractRepository;
use Repositories\PlayerRepository;
use Repositories\TeamRepository;
use Repositories\TransactionRepository;

#[RouteController]
class DashboardController {
    public function __construct(private View $view) {}

    #[Route("dashboard", ["GET"], true, "ADMIN")]
    public function index() {
        $this->view->render("/dashboard/dashboard.php");
    }

    #[Route("dashboard/transfers/create", ["GET"], true, "ADMIN")]
    public function createTransfer(){
        $options = [];
        $this->view->render("dashboard/create_transfer.php", $options);
    }
}