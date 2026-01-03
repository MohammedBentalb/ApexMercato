<?php

namespace Repositories;

use Core\ORM\EntityManager;

class BaseRepository{
    public function __construct(protected EntityManager $manager) {}
    protected static string $table = "users";
    protected static string $entityClass;

    public function findOne(int $id){}
    public function findAll(int $id){}
    public function create(){}
    public function update(int $id){}
    public function delete(int $id){}
}