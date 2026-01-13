<?php

namespace Models;

use Core\Attributes\Preserve;
use Core\Attributes\Required;
use Core\Attributes\Table;

#[Table('transfers')]
class Transfer {
    #[Preserve]
    private ?int $id = null;
    #[Preserve]
    #[Required]
    private string $playerId;
    #[Preserve]
    #[Required]
    private ?int $departureTeamId;
    #[Preserve]
    #[Required]
    private string $arrivalTeamId;
    #[Preserve]
    #[Required]
    private string $status;
    #[Preserve]
    #[Required]
    private int $amount;

    public function setId(int $value){
        $this->id = abs($value);
    }

    public function getId(){
        return $this->id;
    }
    
    public function setPlayerId(string $value){
        $this->playerId= $value;
    }

    public function getPlayerId(){
        return $this->playerId;
    }
    
    public function setDepartureTeamId(int | null $value){
        $this->departureTeamId= $value;
    }

    public function getDepartureTeamId(){
        return $this->departureTeamId;
    }

    public function setArrivalTeamId(int $value){
        $this->arrivalTeamId= $value;
    }

    public function getArrivalTeamId(){
        return $this->arrivalTeamId;
    }

    public function setAmount(int $value){
        $this->amount = $value;
    }
    public function getAmount(){
        return $this->amount;
    }

    public function setStatus(string $value){
        $this->status = $value;
    }

    public function getStatus(){
        return $this->status;
    }
}