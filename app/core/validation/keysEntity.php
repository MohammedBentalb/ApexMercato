<?php

namespace Core\Validation;

class KeysEntity{
    public function __construct(private array $fields, private array $placeholders, private array $values, private ?string $tableName = null) {}

    public function getFields(){
        return implode(", ", $this->fields);
    }
    
    public function getPlaceholders(bool $update = false){
        if(!$update) return implode(", ", $this->placeholders);
        $group = [];
        foreach($this->values as $key => $value){
            $group[] =  "$key = :$key";
        }
        return $group;
    }

    public function getValues(){
        return $this->values;
    }
    
    public function getTableName(){
        return $this->tableName;
    }
}