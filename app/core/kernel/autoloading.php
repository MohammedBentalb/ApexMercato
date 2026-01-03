<?php 

namespace Core\kernel;
use Exception;

class Autoloading{
    public static function initialize(){
        spl_autoload_register(function($className){
            $file = "app/". str_replace("\\", "/", $className) . ".php";
            if(!is_file($file)){
                return throw new Exception("$className is not found");
            }
            require_once $file;
        });
    }
}