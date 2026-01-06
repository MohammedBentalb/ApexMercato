<?php 

namespace Core\Database;
use PDO;
use PDOException;

class PostgresDatabase implements IDB{
    function getConnection(){
        try{
            return new PDO("pgsql:host=localhost;port=5432;dbname=ApexDB",
            "postgres","bentalb",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        }catch(PDOException $e){
            die("Connection failed: " . $e->getMessage());
        }
    }
}