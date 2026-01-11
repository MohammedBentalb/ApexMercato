<?php
namespace Core\Services;

use Core\Attributes\OneToMany;
use Core\Attributes\Table;
use Exception;
use ReflectionClass;

class AliasExtractor {
    public function __construct(private TableResolver $tableResolver, private Strings $strings) {}

    public function extract(string $entityClass, string $entityTable) {
        $relations = $this->getRelation($entityClass);
        $baseTable = $entityTable;
        $baseAlias = strtolower($baseTable);
        $joins = [];
        $selectAliases = [];
        $selectAliases[] = implode(', ', $this->aliasAllProperties($entityClass));

        foreach ($relations as $relation) {
            $joinTable = $relation['joinTable'];
            $joinAlias = strtolower($joinTable);
            $joins[] = "LEFT JOIN {$joinTable} {$joinAlias} ON {$joinAlias}.{$relation['joinKey']} = {$baseAlias}.id";
            $selectAliases[] = implode(', ', $this->aliasAllProperties($relation['targetModel']));
        }
        return new AliasesEntity ($baseTable, $baseAlias, $joins, $selectAliases);
    }
    
    public function getRelation(string $class){
        $relations = [];
        $ref = new ReflectionClass($class);
        if(!$ref->isUserDefined()) throw new Exception("$class is not a valid class");

        foreach($ref->getProperties() as $property){
            foreach($property->getAttributes(OneToMany::class) as $hasRelation){
                    $OneToMany = $hasRelation->newInstance();
                    $JoinKey = $OneToMany->foreignKey;
                    $joinTable = $this->tableResolver->getTableName($OneToMany->tergetModel);
                    $relations[] = ["joinKey" => $JoinKey, "joinTable" => $joinTable, "targetModel" => "$OneToMany->tergetModel"];    
            }
        }
        return $relations;
    }

    public function aliasAllProperties(string $classModel){
        $ref = new ReflectionClass($classModel);
        if(!$ref->isUserDefined()) throw new Exception("$classModel is not a valid class");
        $tableClass = $ref->getAttributes(Table::class)[0] ?? null;
        if(!$tableClass) throw new Exception("$classModel does not have db table");
        
        $table = $tableClass->newInstance()->tableName;
        $aliases = [];

        foreach($ref->getProperties() as $property){
            $name =  $property->getName();
             if(in_array($name, ["contract", "team", "roster"])) continue ;
            $baseAliase = $table;
            $aliases[] =  $baseAliase ."." . $this->strings->toSnakeCase($name) . " AS " . $table ."_" . $this->strings->toSnakeCase($name);
        }
        return $aliases;
    }
}