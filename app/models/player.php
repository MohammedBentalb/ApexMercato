<?php

namespace Models;

use Core\Attributes\OneToMany;
use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;
use Models\Person;

#[Table('players')]
class Player extends Person{

    #[Preserve]
    #[Required]
    private string $position;

    #[Preserve]
    #[Required]
    private int $marketValue;
    
    #[OneToMany("player_id", Contract::class)]
    private ?Contract $contract = null;

    public function setPosition(string $value){
        return $this->position = $value;
    }

    public function getPosition(){
        return $this->position;
    }

    public function setContracts(Contract $value){
        $this->contract = $value;
    }
    
    public function getContracts(){
        return $this->contract;
    }

    public function setMarketValue(int $value){
        $this->marketValue = $value;
    }
    
    public function getMarketValue(){
        return $this->marketValue;
    }
}