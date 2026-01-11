<?php

namespace Models;

use Core\Attributes\Preserve;
use Core\Attributes\Required;
use DateTime;

class Person {
    #[Preserve]
    protected ?int $id = null;
    #[Preserve]
    #[Required]
    protected string $nationality;
    #[Preserve]
    #[Required]
    protected string $name;
    #[Preserve]
    #[Required]
    protected string $email;
   
    protected string $createdAt;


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
    
    public function setNationality(string $value){
        $this->nationality= $value;
    }

    public function getNationality(){
        return $this->nationality;
    }
    public function setEmail(string $value){
        $this->email= $value;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setCreatedAt(string $value){
        $this->createdAt = $value;
    }

    public function getCreatedAt(){
        return $this->createdAt;
    }
}