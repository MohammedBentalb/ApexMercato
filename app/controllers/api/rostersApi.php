<?php

namespace Controllers\API;

use Core\Attributes\Route;
use Core\Http\Request;
use Core\Services\ObjectToArray;
use Core\Services\TableResolver;
use Models\Coach;
use Models\Contract;
use Models\Player;
use Models\Team;
use Repositories\ApiRepository;

class RostersApi {
    public function __construct(private TableResolver $tableResolver, private ApiRepository $api, private ObjectToArray $toArray) {}
    #[Route("apex/api/publicData", ["GET"])]
    public function getRequet(Request $request){
        $searchFor = $request->getQuery("search");
        $filterBy = $request->getQuery("filter");
        $needs = $request->getQuery("need");

        $returns = [Player::class, Coach::class, Contract::class, Team::class];
        $allowed = [];
        foreach($returns as $item){
            $parts = explode("\\", $item);
            $allowed[] = lcfirst(end($parts));
        }

        $result = match ($needs) {
            $allowed[0] => $returns[0],
            $allowed[1] => $returns[1],
            $allowed[2] => $returns[2],
            $allowed[3] => $returns[3],
            default => ""
        };
        if(!$result){
            echo json_encode("fin ghadi");
            exit();
        }
        $printable = [];
        
        $members = $this->api->filtterBayName("%$searchFor%", "%$filterBy%", $result, $this->tableResolver->getTableName($result));
        if($members) $members = array_values($members);
        if($members) $printable = $this->toArray->convertToString($members);
        
        echo json_encode($printable);
    }
}


