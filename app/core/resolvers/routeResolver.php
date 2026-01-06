<?php 

namespace Core\Resolvers;

use Core\Container\Container;
use Core\Services\ResolveMethodParams;
use ReflectionMethod;

class RouteResolver{
    public function __construct(private ResolveMethodParams $resolveMethodParams) {}

    public function resolveRoute(array $routeInfo, array $params){
        $controller = $routeInfo["controller"];
        $method = $routeInfo["method"];
        $auth = $routeInfo['auth'];
        $role = $routeInfo['role'];

        $args = $this->resolveMethodParams->resolveParams($controller, $method);
        $params = [...$params, ...$args];
        call_user_func([Container::getInstance($controller), $method], ...$params);
    }
}