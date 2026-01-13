<?php

namespace Repositories;
use Models\Transfer;

final class TransferRepository extends BaseRepository{
    protected static string $table = "transfers";
    protected static string $entityClass = Transfer::class;
}