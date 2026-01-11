<?php

namespace Core\Services;

use Core\Attributes\Table;
use Error;
use Exception;
use ReflectionClass;

class ObjectToArray{
    public function convertToString(array $entities):array {
        if(!$entities) return [];
        $result = [];
        foreach($entities as $entity){
            $arrayFromEntity = [];
            $ref = new ReflectionClass($entity);
            if(!$ref->isInstantiable()) throw new Exception("{$ref->getName()} is not a class");
            $table = $ref->getAttributes(Table::class)[0];
            if(!$table) throw new Error("table attribute must be added");

            $tableName = ($table->newInstance())->tableName;
            foreach($ref->getProperties() as $property){
                $type = $property->getType();
                if(!$type->isBuiltin()){
                    $value = $this->convertToString([$property->getValue($entity)]);
                    $value = reset($value);
                    foreach($value as $key => $val){
                        $arrayFromEntity[$key] = $val;
                    }
                    continue;
                }
                $name = $property->getName();
                $arrayFromEntity[$tableName. "_" . $name] = $property->getValue($entity);
            }
            $result[] = $arrayFromEntity;
        }
        return $result;
    }
}