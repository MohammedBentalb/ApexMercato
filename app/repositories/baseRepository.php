<?php

namespace Repositories;

use Core\ORM\EntityManager;
use Core\Services\aliasExtractor;
use Core\Services\EntityFiller;
use Core\Validation\EntityResolver;  

class BaseRepository {
    public function __construct(protected EntityManager $manager, protected EntityResolver $resolver, protected EntityFiller $filler, protected AliasExtractor $aliasExtractor) {}
    protected static string $table;
    protected static string $entityClass;
 
    public function create($entity): bool{
        $data = $this->resolver->resolve($entity);
        var_dump("INSERT INTO " . static::$table . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")", $data->getValues());
        $res = $this->manager->execute("INSERT INTO " . static::$table . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")", $data->getValues());
        return $res;
    } 

    public function update($entity): bool{
        $data = $this->resolver->resolve($entity);
        $res = $this->manager->execute("UPDATE " . static::$table . " SET ". implode(" ,", $data->getPlaceholders(true)) ." where id = :id", $data->getValues());
        return $res;
    }

    public function findAll() {       
        $aliasesEntity = $this->aliasExtractor->extract(static::$entityClass, static::$table);
        $res = $this->manager->select("SELECT ". implode(",", $aliasesEntity->selectAliases) . " FROM $aliasesEntity->baseTable $aliasesEntity->baseAlias " . implode(" ", $aliasesEntity->joins) ." ORDER BY " . $aliasesEntity->baseAlias. ".created_at", []);
        return $res ? $this->filler->fillEntity(static::$entityClass, $res) : null;
    }

    public function filtterBayName( string $search, string $filter, string $entityClass,string $table) {
        $aliases = $this->aliasExtractor->extract($entityClass, $table);
        $conditions = [];
        $options = [];
        if ($search !== "%%") {
            $conditions[] = $aliases->baseAlias . ".name ILIKE :search";
            $options["search"] = $search;
        }
        if ($filter !== "%%") {
            $conditions[] = $aliases->baseAlias . ".nationality ILIKE :filter";
            $options["filter"] = $filter;
        }
        $where = $conditions ? " WHERE " . implode(" AND ", $conditions) : "";
        $sql = "SELECT " . implode(", ", $aliases->selectAliases) . " FROM {$aliases->baseTable} {$aliases->baseAlias} " . implode(" ", $aliases->joins) . $where . " ORDER BY {$aliases->baseAlias}.created_at";
        $res = $this->manager->select($sql, $options);
        return $res ? $this->filler->fillEntity($entityClass, $res) : null;
    }

    public function findById(int $id){
        $aliasesEntity = $this->aliasExtractor->extract(static::$entityClass, static::$table);
        $res = $this->manager->select("SELECT ". implode(",", $aliasesEntity->selectAliases) . " FROM $aliasesEntity->baseTable $aliasesEntity->baseAlias " . implode(" ", $aliasesEntity->joins) ." WHERE " . $aliasesEntity->baseAlias .".id = :id ORDER BY " . $aliasesEntity->baseAlias . ".created_at", ["id" => $id]);
        return $res ? $this->filler->fillEntity(static::$entityClass, $res) : null;
    }

    public function delete(int $id): bool{
        $res = $this->manager->execute("DELETE FROM " . static::$table . " WHERE id = :id", ["id" => $id]);
        return $res;
    }   
}