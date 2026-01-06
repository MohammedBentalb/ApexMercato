<?php

namespace Core\Services;

use Core\Container\Container;
use ReflectionMethod;

class ResolveMethodParams {
    public function resolveParams($controller, $method){
        $args = [];
        $ref = new ReflectionMethod($controller, $method);
        foreach($ref->getParameters() as $parameter){
            $type = $parameter->getType();
            if($type && !$type->isBuiltin()){
                $args[] = Container::getInstance($type->getName());
            }
        }
        return $args;
    }
}