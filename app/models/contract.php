<?php

namespace Models;

use DateTime;

class Contract {
    public function __construct(int $id, int $salary, private int $intdealValue, private DateTime $date) {
    }
}