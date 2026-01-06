<?php

namespace Models;

use Attributes\OneToMany;

class Coash extends Person{
    #[OneToMany()]
    private CoachContract $contract;

    public function setContract(CoachContract $value){
        $this->contract = $value;
    }
    
    public function getContract(){
        return $this->contract;
    }
}