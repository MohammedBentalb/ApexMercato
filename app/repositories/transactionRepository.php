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
use Models\Team;
use Models\Transfer;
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
            return true;
        }catch(PDOException | Exception $e){
            var_dump($e);
            $this->pdo->rollBack();
            return false;
        }

    } 

    public function transferRoster(Player|Coach $roster, Contract $newContract, Team $arrival, ?Team $departure, Transfer $transfer){
        try {
            $this->pdo->beginTransaction();
            foreach ([$arrival, $departure] as $team) {
                if ($team) {                   
                    $data = $this->resolver->resolve($team);
                    $stm = $this->pdo->prepare("UPDATE " . $data->getTableName() . " SET " . implode(" ,", $data->getPlaceholders(true)) . " WHERE id = :id");
                    $stm->execute($data->getValues());
                }
            }

            $oldContractId = $roster->getContracts()?->getId();
            if ($oldContractId) {
                $stm = $this->pdo->prepare("DELETE FROM contracts WHERE id = :id");
                $stm->execute(['id' => $oldContractId]);
            }

            if ($roster instanceof Player) {
                $newContract->setPlayerId($roster->getId());
            } else {
                $newContract->setCoachId($roster->getId());
            }
            

            $data = $this->resolver->resolve($newContract);
            $stm = $this->pdo->prepare( "INSERT INTO " . $data->getTableName() . " (" . $data->getFields() . ") VALUES (" . $data->getPlaceholders() . ")");
            $res = $stm->execute($data->getValues());
            if (!$res) throw new Exception("chihaja mahiyach");
           
            $data = $this->resolver->resolve($transfer);
            $stm = $this->pdo->prepare( "INSERT INTO " . $data->getTableName() . " (" . $data->getFields() . ") VALUES (" . $data->getPlaceholders() . ")");
            $res = $stm->execute($data->getValues());
            if (!$res) throw new Exception("chihaja mahiyach f transfer model");


            $this->pdo->commit();
            return true;
        } catch (PDOException | Exception $e) {
            var_dump($e);
            $this->pdo->rollBack();
            return false;
        }
    }

}