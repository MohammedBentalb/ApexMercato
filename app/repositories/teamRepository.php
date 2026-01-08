<?php

namespace Repositories;
use Models\Team;

class TeamRepository extends BaseRepository{
    public static string $table = "teams";
    public static string $entityClass = Team::class;
}