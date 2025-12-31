<?php

namespace Models;

class Person {
    protected Contract $contract;
    public function __construct(protected int $id, protected string $name, protected string $nationality, protected string $email) {
        $this->id = $id;
        $this->name = $name;
        $this->nationality = $nationality;
        $this->email = $email;
    }
}