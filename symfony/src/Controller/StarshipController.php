<?php

namespace App\Controller;

use App\Repository\StarshipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StarshipController extends AbstractController
{
    public function __construct(private StarshipRepository $starshipRepository)
    {

    }
    #[Route('/starships/{id<\d+>}', name: 'app_starship_show', methods: ['GET'])]
    public function show(int $id): Response
    {
        $starship = $this->starshipRepository->findOne($id);
        if(!$starship) {
            throw $this->createNotFoundException("Starship not found");
        }

        return $this->render("starship/show.html.twig", ['starship' => $starship]);
    }

}
