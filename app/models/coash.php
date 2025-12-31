<?php

namespace Models;


class Coash extends Person{

    public function __construct(protected int $id, private string $coashingStyle, private int $yearsOfExperience ) {
        parent::__construct($id); 
        $this->yearsOfExperience = $yearsOfExperience;
        $this->coashingStyle = $coashingStyle;
    }

}