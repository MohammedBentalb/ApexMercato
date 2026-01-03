<?php

namespace Controllers\auth;

use Core\Attributes\Route;
use Core\Attributes\RouteController;
use Repositories\UserRepository;

#[RouteController]
class AuthentificationController {
    public function __construct(private UserRepository $userRepository) {}

    #[Route("auth/login", "GET")]
    public function login() {
        echo("hi , login there");
        $this->userRepository->findOne(1);
    }
    
    #[Route("auth/register", "GET")]
    public function register() {
        echo("hi, register there");
    }
}