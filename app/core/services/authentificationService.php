<?php

namespace Core\Services;

use Core\Validation\AuthValidation;
use Exception;
use Repositories\UserRepository;

class AuthentificationService {
    
    public function __construct(private SessionService $session, private UserRepository $userRepository, private AuthValidation $validateAuth) {} 
    
    public function authenticate(string $email, string $hashedPassword){
        $email = $this->validateAuth->validateEmail($email);
        if($email) return "uncorrect email format";

        $user =  $this->userRepository->findByEmail($email);
        if(!$user) throw new Exception("user, with $email is not found");
        $user = reset($user); 
        $password = $this->validateAuth->validatePassword($hashedPassword, $user->getEmail());
        if($password){
            $this->session->setUserId($user->getId());
            return true;
        }
        return false;
    }  

    public function getUser(){
        $userId = $this->session->getUserId();
        if(!$userId) return null;
        $user = $this->userRepository->findById($userId);
        return $user ? reset($user) : null;
    }
}