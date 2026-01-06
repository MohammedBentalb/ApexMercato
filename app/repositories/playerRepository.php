<?php

namespace Repositories;
use Models\Player;

class PlayerRepository extends BaseRepository{
    protected static string $table = "players";
    protected static string $entityClass = Player::class;
}