<?php

namespace App\Controller;

use App\Repository\StarshipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'main')]
    public function homepageAction(StarshipRepository $starshipRepository)
    {
        $starships = $starshipRepository->findAll();
        $count = count($starships);
        return $this->render('main/homepage.html.twig',[
            'count' => $count,
            'starships' => $starships
        ]);
    }

}
