<?php

namespace Core\Services;

class SessionService{
    private static string $USERkEY = "USER_ID";
    private static string $MESSAGE = 'server_message';
    
    public function Start(){
        if(session_status() !== PHP_SESSION_ACTIVE){
            session_start();
        }
    }

    public function setUserId(int $userId){
        $_SESSION[self::$USERkEY] = $userId;
        session_regenerate_id();
    }
    
    public function getUserId(){
        return isset($_SESSION[self::$USERkEY]) ? $_SESSION[self::$USERkEY] : null;
    }
    
    public function clearUser(){
        unset($_SESSION[self::$USERkEY]);
        session_regenerate_id(true);
    }

    public function setMessage(string $key, string $message){
        $_SESSION[self::$MESSAGE][$key] = $message;
    }

    public function getMessage(string $key) {
        if (!isset($_SESSION[self::$MESSAGE][$key])) {
            return null;
        }

        $message = $_SESSION[self::$MESSAGE][$key];
        unset($_SESSION[self::$MESSAGE][$key]);

        return $message;
    }
}
