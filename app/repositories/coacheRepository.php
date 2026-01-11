<?php

namespace Repositories;

use Models\Coach;

class CoacheRepository extends BaseRepository{
    protected static string $table = "coaches";
    protected static string $entityClass = Coach::class;

    public function findByEmail(string $email){
    $aliasesEntity = $this->aliasExtractor->extract(static::$entityClass, static::$table);
    $res = $this->manager->select("SELECT ". implode(",", $aliasesEntity->selectAliases) . " FROM $aliasesEntity->baseTable $aliasesEntity->baseAlias " . implode(" ", $aliasesEntity->joins) ." WHERE " . $aliasesEntity->baseAlias .".email = :email ORDER BY " . $aliasesEntity->baseAlias . ".created_at", ["email" => $email]);
    return $res ? $this->filler->fillEntity(static::$entityClass, $res) : null;
    }
}