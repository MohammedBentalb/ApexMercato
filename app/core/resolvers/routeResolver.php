<?php 

namespace Core\Resolvers;

use Core\Container\Container;

class RouteResolver{
    public function __construct() {}

    public function resolveRoute(array $routeInfo, ?int $params){
        $controller = $routeInfo["controller"];
        $method = $routeInfo["method"];
        $auth = $routeInfo['auth'];
        $role = $routeInfo['role'];
        call_user_func([Container::getInstance($controller), $method], $params);
    }
}