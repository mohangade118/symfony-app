<?php

namespace App\Repository;

use App\Model\Starship;
use Psr\Log\LoggerInterface;

class StarshipRepository
{
    public function __construct(private LoggerInterface $logger){
    }
    public function findAll(): array
    {
        $this->logger->info("Starships collection started from repository");
        return [
            new Starship(1,
                'USS Enterprise',
                'Explorer',
                'James T. Kirk',
                'Active'
            ),
            new Starship(2,
                'Millennium Falcon',
                'Light Freighter',
                'Han Solo',
                'Active'
            ),
            new Starship(3,
                'Serenity',
                'Firefly-class Transport',
                'Malcolm Reynolds',
                'Active'
            ),
        ];
    }

    public function findOne(int $id): ?Starship
    {
        $all = $this->findAll();
        return $all[$id] ?? null;
    }

}
