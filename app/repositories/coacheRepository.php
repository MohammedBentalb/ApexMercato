<?php

namespace Repositories;

use Models\Coach;

class CoacheRepository extends BaseRepository{
    protected static string $table = "coaches";
    protected static string $entityClass = Coach::class;
}