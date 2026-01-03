<?php

namespace Core\Service;

class SessionService{
    private string $USERkEY = "USER_ID";

    public function Start(){
        if(session_status() !== PHP_SESSION_ACTIVE){
            session_start();
        }
    }

    public function setUserId(int $userId){
        $_SESSION[self::$USERkEY] = $userId;
    }

    public function getUserId(){
        return isset($_SESSION[self::$USERkEY]) ? $_SESSION[self::$USERkEY] : null;
    }

    public function clearUser(){
        unset($_SESSION[self::$USERkEY]);
    }
}
