<?php

namespace Core\Http;

class Request{
    public function getRequestType(){
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getPath(){
        return $_SERVER['REQUEST_URI'];
    }

    public function getQuery($query){
        return isset($_GET[$query]) ? $_GET[$query] : null;
    }

    public function getParam($param){
        return isset($_POST[$param]) ? $_POST[$param] : null;
    }
}