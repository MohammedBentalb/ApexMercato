<?php

namespace Core\Validation;

use Core\Attributes\DefaultValue;
use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;
use Core\Services\Strings;
use Exception;
use ReflectionClass;

class EntityResolver {
    public function __construct(private Strings $strings) {}
    public function resolve($entity){
        $fields = [];
        $placeHolders = [];
        $values = [];
        $ref = new ReflectionClass($entity);
        
        $tableAttribute = $ref->getAttributes(Table::class)[0];
        $tableAttribute && $tableName = ($tableAttribute->newInstance())->tableName;
        foreach($ref->getProperties() as $property){
            if(!$property->getAttributes(Preserve::class)){
                continue;
            }

            $value = $property->getValue($entity);
            $hasDefaults = $property->getAttributes(DefaultValue::class);
            if($value === null && $hasDefaults){
                $value = $hasDefaults[0]->newInstance()->value;
                $property->setValue($entity, $value);
            }

            if($value === null && $property->getAttributes(Required::class)){
                return throw new Exception("{$property->getName()} is required,  but we reciesved $value");
            }

            $name = $this->strings->toSnakeCase($property->getName());
            if($name === "id" && $value === null) continue;

            $fields[] = $name; 
            $placeHolders[] = ":$name"; 
            $values[$name] = $value !== "" ? $value : null; 
        }
        return new KeysEntity($fields, $placeHolders, $values, $tableName);
    }
}