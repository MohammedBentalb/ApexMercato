<?php

namespace Repositories;

use Core\Database\IDB;
use Core\ORM\EntityManager;
use Core\Services\AliasExtractor;
use Core\Services\EntityFiller;
use Core\Validation\EntityResolver;
use Exception;
use Models\Coach;
use Models\Contract;
use Models\Player;
use PDO;
use PDOException;

final class TransactionRepository{
    private ?PDO $pdo = null;
    public function __construct(protected EntityManager $manager, protected EntityResolver $resolver, protected EntityFiller $filler, protected AliasExtractor $aliasExtractor, private IDB $database) {
        $this->pdo = $this->database->getConnection();
    }
    public function insertRoster(Player | Coach $roster, Contract $contract, bool $update = false){
        try{
            $this->pdo->beginTransaction();
            $data = $this->resolver->resolve($roster);
            // echo "<pre>";
            // var_dump("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            // echo "<pre>";
            
            $stm = $update ? "UPDATE " . $data->getTableName() . " SET ". implode(" ,", $data->getPlaceholders(true)) ." where id = :id" : $this->pdo->prepare("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            $res = $stm->execute($data->getValues());
            
            $data->getTableName() === "players" ? $contract->setPlayerId($this->pdo->lastInsertId()) : $contract->setCoachId($this->pdo->lastInsertId());
            $data = $this->resolver->resolve($contract);
            echo "<pre>";
            var_dump("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            var_dump($data->getValues());
            echo "<pre>";
            
            $stm = $this->pdo->prepare("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            $res = $stm->execute($data->getValues());
            if($res) {
                $this->pdo->commit();
                return $res;
            }
            throw new Exception("something not ok");
        }catch(PDOException | Exception $e){
            var_dump($e);
            $this->pdo->rollBack();
            return false;
        }
    } 
}