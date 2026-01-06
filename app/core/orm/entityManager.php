<?php 

namespace Core\ORM;

use Core\Database\IDB;
use PDO;

class EntityManager {
    private ?PDO $conn = null;
    public function __construct(private IDB $database) {
        $this->conn = $this->database->getConnection();
    }

    public function select(string $query, array $params) : array | null{
        $stm = $this->conn->prepare($query);
        $stm->execute($params);
        $res = $stm->fetchAll();
        return $res;
    }

    public function execute(string $query, array $params) : bool{
        $stm = $this->conn->prepare($query);
        return $stm->execute($params);   
    }
}