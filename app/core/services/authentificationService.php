<?php

namespace Core\Service;
use Repositories\UserRepository;

class AuthentificationService{
    
    public function __construct(private SessionService $session, private UserRepository $userRepository) {}    
    public function getUser(){
        $userId = $this->session->getUserId();
        if(!$userId) return null;
        
        $user = $this->userRepository->findOne($userId);
        return $user ? $user : null;
    }
}