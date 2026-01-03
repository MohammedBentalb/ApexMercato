<?php

use Core\Database\IDB;
use Core\Database\PostgresDatabase;

$config = [IDB::class => PostgresDatabase::class];