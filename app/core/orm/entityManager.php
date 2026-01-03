<?php 

namespace Core\ORM;

use Core\Database\IDB;
use PDO;

class EntityManager {
    private ?PDO $conn = null;
    public function __construct(private IDB $database) {
        $this->conn = $this->database->getConnection();
    }
    
    public function findOne(int $id){
        $stm = $this->conn->prepare("Select * from users where id = :id ");
        $stm->execute(["id" => $id]);
        $res = $stm->fetch();
        return $res ? $res : null;
    }
}