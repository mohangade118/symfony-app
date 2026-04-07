<?php

namespace App\Controller;

use App\Model\Starship;
use App\Repository\StarshipRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/starships')]
class StarshipApiController extends AbstractController
{
    public function __construct(private StarshipRepository $starshipRepository, private LoggerInterface $logger)
    {

    }
    #[Route('', name: 'starships', methods: ['GET'])]
    public function getCollection(): Response
    {
        $this->logger->info("Starships collection started");
        $starships = $this->starshipRepository->findAll();

        return $this->json($starships, Response::HTTP_OK);
    }

    #[Route('/{id<\d+>}', name: 'starship', methods: ['GET'])]
    public function get(int $id): Response
    {
        $starship = $this->starshipRepository->findOne($id);
        if(!$starship) {
            return $this->json(null, Response::HTTP_NOT_FOUND);
        }
        return $this->json($starship, Response::HTTP_OK);
    }
}
