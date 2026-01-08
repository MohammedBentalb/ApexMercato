<?php

namespace Repositories;

use Core\Database\IDB;
use Core\ORM\EntityManager;
use Core\Services\AliasExtractor;
use Core\Services\EntityFiller;
use Core\Validation\EntityResolver;
use Exception;
use Models\Contract;
use Models\Player;
use PDO;
use PDOException;

final class TransactionRepository{
    private ?PDO $pdo = null;
    public function __construct(protected EntityManager $manager, protected EntityResolver $resolver, protected EntityFiller $filler, protected AliasExtractor $aliasExtractor, private IDB $database) {
        $this->pdo = $this->database->getConnection();
    }
    public function insertPlayer(Player $player, Contract $contract){
        $this->pdo->beginTransaction();
        try{

            $data = $this->resolver->resolve($player);
            $stm = $this->pdo->prepare("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            $res = $stm->execute($data->getValues());
            
            $contract->setPlayerId($this->pdo->lastInsertId());
            $data = $this->resolver->resolve($contract);
            
            $stm = $this->pdo->prepare("INSERT INTO " . $data->getTableName() . " (". $data->getFields() .") VALUES (". $data->getPlaceholders() .")");
            $res = $stm->execute($data->getValues());

            if($res) {
                $this->pdo->commit();
                return $res;
            }
            throw new Exception("something not ok");
        }catch(PDOException | Exception $e){
            $this->pdo->rollBack();
            return false;
        }
    } 
}