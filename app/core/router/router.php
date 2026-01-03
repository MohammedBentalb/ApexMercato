<?php

namespace Core\Router;
use Core\Attributes\Route;
use Core\Resolvers\RouteResolver;
use Exception;
use ReflectionClass;

class Router {
    public function __construct(private RouteResolver $routeResolver) {}
    private array $routes = [];

    public function CollectRoutes(){
        $filesPath = glob("./app/controllers/**/*.php");
        foreach($filesPath as $filePath){
            $className = str_replace(["./app/", ".php", "/"], ["", "", "\\"], $filePath);
            $ref = new ReflectionClass($className);
            if(!$ref->isInstantiable()) throw new Exception("$className is not an actual class");

            foreach($ref->getMethods() as $method){
                if($method->isConstructor()) continue;
                $routeAttribute = $method->getAttributes(Route::class)[0] ?? null;
                if(!$routeAttribute) throw new Exception("{$method->getName()} is not an actual class");
                $requestMethod = $routeAttribute->newInstance()->method;
                $routePath = $routeAttribute->newInstance()->path;
                $auth = $routeAttribute->newInstance()->auth;
                $role = $routeAttribute->newInstance()->role;

                $this->routes[] = ["method" => $method->getName(), "controller" => $className, "requestMethod" => $requestMethod, "routePath" => $routePath, "auth" => $auth, "role" => $role];
            }
        }
    }

    public function dispatch(){
        $url = trim($_SERVER['REQUEST_URI'], "/");
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $params = [];
        foreach($this->routes as $route){
            if($route["routePath"] === "/" && $url === "") $url = "/";
            $pathregex = "#^" . str_replace("{id}", "(\d+)", $route["routePath"]) . "$#";
            if(preg_match($pathregex, $url, $params)){
                array_shift($params);
                $arg = isset($params[0]) ? (int) $params[0] : null;
                $RouteResolver = $this->routeResolver->resolveRoute($route, $arg);
            }
        }
    }
}