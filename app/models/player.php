<?php

namespace Models;

use Core\Attributes\OneToMany;
use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;
use Models\Person;
use Models\playerContract;

#[Table('players')]
class Player extends Person{

    #[Preserve]
    #[Required]
    private string $position;

    #[Preserve]
    #[Required]
    private int $marketValue;
    
    #[OneToMany("player_id", playerContract::class)]
    private playerContract $contract;

    public function setPosition(string $value){
        return $this->position = $value;
    }

    public function getPosition(){
        return $this->position;
    }

    public function setPlayerContracts(playerContract $value){
        $this->contract = $value;
    }
    
    public function getPlayerContracts(playerContract $value){
        return $this->contract;
    }

    public function setMarketValue(int $value){
        $this->marketValue = $value;
    }
    
    public function getMarketValue(){
        return $this->marketValue;
    }
}