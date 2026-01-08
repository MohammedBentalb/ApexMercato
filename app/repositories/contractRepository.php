<?php

namespace Repositories;

use Models\Contract;

class ContractRepository extends BaseRepository {
    public static string $table = "contracts"; 
    public static string $entityClass = Contract::class; 
}