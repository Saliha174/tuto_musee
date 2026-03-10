<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProgressController extends AbstractController
{
    #[Route('/progress', name: 'progress_index')]
    public function index(): Response
    {
        $progress = [
            'missionTitle' => 'Mission Égypte',
            'missionStatus' => 'En cours',
            'artworksFound' => 1,
            'totalArtworks' => 2,
            'finalRiddleAttempts' => 1,
        ];

        $artworks = [
            [
                'title' => 'Statue du pharaon',
                'status' => 'Trouvé',
                'attempts' => 1,
            ],
            [
                'title' => 'Peinture funéraire',
                'status' => 'Non trouvé',
                'attempts' => 2,
            ],
        ];

        return $this->render('progress/index.html.twig', [
            'progress' => $progress,
            'artworks' => $artworks,
        ]);
    }
}
