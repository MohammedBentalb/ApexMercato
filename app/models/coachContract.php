<?php

namespace Models;

use Core\Attributes\OneToMany;
use Core\Attributes\Table;
use DateTime;

#[Table("coach_contracts")]
class Contract {

    #[OneToMany()]
    protected Contract $contract;
    
}