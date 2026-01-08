<?php

namespace Models;

use Core\Attributes\OneToMany;
use Core\Attributes\Table;

#[Table("coaches")]
class Coach extends Person{
    
    #[OneToMany("coach_id", Contract::class)]
    private ?Contract $contract = null;

    public function setContracts(Contract $value){
        $this->contract = $value;
    }
    public function getContracts(){
        return $this->contract;
    }
}