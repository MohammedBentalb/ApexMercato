<?php

namespace Models;

use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;

#[Table('teams')]
class Team {
    #[Preserve]
    private ?int $id = null;
    #[Preserve]
    #[Required]
    private string $name;
    #[Preserve]
    #[Required]
    private int $budget;
    #[Preserve]
    #[Required]
    private string $manager;

    public function setId(int $value){
        $this->id = abs($value);
    }

    public function getId(){
        return $this->id;
    }
    
    public function setName(string $value){
        $this->name= $value;
    }

    public function getName(){
        return $this->name;
    }
    
    public function setBudget(int $value){
        $this->budget= $value;
    }

    public function getBudget(){
        return $this->budget;
    }

    public function setmanager(string $value){
        $this->manager= $value;
    }

    public function getmanager(){
        return $this->manager;
    }
}