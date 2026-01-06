<?php

namespace Models;

use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;

#[Table("player_contracts")]
class playerContract {
    #[Preserve]
    private ?int $id = null;
    #[Preserve]
    #[Required]
    private int $playerId;
    #[Preserve]
    #[Required]
    private int $teamId;
    #[Preserve]
    #[Required]
    private int $salary;
    #[Preserve]
    #[Required]
    private string $startDate;
    #[Preserve]
    #[Required]
    private ?string $endDate = null;

    public function setId(int $value){
        $this->id = abs($value);
    }

    public function getId(){
        return $this->id;
    }

    public function setPlayerId(int $value){
        $this->playerId = abs((int) $value);
    }

    public function getPlayerId(){
        return $this->playerId;
    }

    public function setTeamId(int $value){
        $this->teamId = abs($value);
    }

    public function getTeamId(){
        return $this->teamId;
    }

    public function setSalary(int $value){
        $this->salary = abs($value);
    }

    public function getSalary(){
        return $this->salary;
    }

    public function setStartDate(string $value){
        $this->startDate = $value;
    }

    public function getStartDate(){
        return $this->startDate;
    }

    public function setEndDate(string | null $value){
        $this->endDate = $value;
    }

    public function getEndDate(){
        return $this->endDate;
    }

}