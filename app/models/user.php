<?php

namespace Models;

use Core\Attributes\DefaultValue;
use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;

#[Table('users')]
class User {
    #[Preserve]
    private ?int $id = null;
    #[Preserve]
    #[Required]
    private string $name;
    #[Preserve]
    #[Required]
    private string $email;
    #[Preserve]
    #[Required]
    private string $password;
    #[Preserve]
    #[Required]
    #[DefaultValue("GUEST")]
    private ?string $role = null;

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
    
    public function setEmail(string $value){
        $this->email= $value;
    }

    public function getEmail(){
        return $this->email;
    }
    
    public function setPassword(string $value){
        $this->password = $value;
    }

    public function getPassword(){
        return $this->password;
    }

    public function setRole(string $value){
        $this->role = $value;
    }

    public function getRole(){
        return $this->role;
    }
}