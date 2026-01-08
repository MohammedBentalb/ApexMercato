<?php

namespace Controllers\auth;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Core\Http\Request;
use Core\Http\Response;
use Core\Render\View;
use Core\Services\SessionService;
use Core\Validation\AuthValidation;
use Models\User;
use Repositories\UserRepository;

#[RouteController]
class AuthentificationController {
    public function __construct(private AuthValidation $validateAuth ,private UserRepository $userRepository, private SessionService $session, private View $view) {}

    #[Route("auth/login", ["GET", "POST"])]
    public function login(Request $request, Response $response) {
        if($this->session->getUserId()) {
            $response->header("/");
            exit();
        }
        
        if($request->getRequestType() === "GET"){
            $vars = [];
            $error = $this->session->getMessage("error");
            $error && $vars["error"] = $error;
            $this->view->render("auth/login.php", $vars);
        }
        
        if($request->getRequestType() === "POST"){   
            $email = $this->validateAuth->validateEmail($request->getParam("user-email"));
            $user = $this->userRepository->findByEmail($email);
            $user = reset($user);
            $ispasswordValid = $this->validateAuth->validatePassword($request->getParam("user-password"), $user->getPassword());
            
            if(!$ispasswordValid){
                $this->session->setMessage("error", "wrong password / email");
                $response->header("/auth/login");
            }

            $this->session->setUserId($user->getId());
            $response->header("/");
        }
    }
    
    #[Route("auth/register", ["GET", "POST"])]
    public function register(Request $request, Response $response) {
        if($this->session->getUserId()) $response->header("/");
            
        if($request->getRequestType() === "GET"){
            $vars = [];
            $error = $this->session->getMessage("error");
            $error && $vars["error"] = $error;
            $this->view->render("auth/register.php", $vars);
        }

        if($request->getRequestType() === "POST"){   
            $name = $request->getParam("user-name");
            $email = $this->validateAuth->validateEmail($request->getParam("user-email"));
            $password = $request->getParam("user-password");
            $ispasswordValid = $this->validateAuth->validatePassword($password);
            $user = $this->userRepository->findByEmail($email);

            if($user){
                $this->session->setMessage("error", "user already exists");
                $response->header("/auth/register");
            }

            if(!$ispasswordValid){
                $this->session->setMessage("error", "wrong password Format");
                $response->header("/auth/register");
            }

            $user = new User();
            $user->setEmail($email);
            $user->setName($name);
            $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
            $this->userRepository->create($user);
            $user = $this->userRepository->findByEmail($email);
            $user = reset($user);
            $this->session->setUserId($user->getId());
            $response->header("/");
        }
    }

    #[Route("auth/logout", ["GET"])]
    public function logout(Response $response){
        $this->session->clearUser();
        $response->header("/");
    }
}