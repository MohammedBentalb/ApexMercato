<?php 

namespace Core\Resolvers;

use Core\Container\Container;
use Core\Http\Request;
use Core\Http\Response;
use Core\Services\AuthentificationService;
use Core\Services\ResolveMethodParams;

class RouteResolver{
    public function __construct(private ResolveMethodParams $resolveMethodParams, private AuthentificationService $authService, private Response $response, private Request $request) {}

    public function resolveRoute(array $routeInfo, array $params){
        $controller = $routeInfo["controller"];
        $method = $routeInfo["method"];
        $auth = $routeInfo['auth'];
        $role = $routeInfo['role'];
        $requestMethods = $routeInfo['requestMethods'];
        
        if($auth){
            $FoundUser = $this->authService->getUser();
            if(!$FoundUser){
                    $this->response->header("/auth/login");
                    exit();
            }
            if(!in_array($FoundUser->getRole(),$role) || !in_array($this->request->getRequestType(), $requestMethods)){
                    $this->response->header($this->request->getPreviousPath());
                    exit();
            }
        }

        $args = $this->resolveMethodParams->resolveParams($controller, $method);
        $params = [...$params, ...$args];
        call_user_func([Container::getInstance($controller), $method], ...$params);
    }
}