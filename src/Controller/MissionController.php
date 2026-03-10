<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MissionController extends AbstractController
{
    #[Route('/missions', name: 'mission_list')]
    public function list(): Response
    {
        $missions = [
            [
                'id' => 1,
                'title' => 'Mission Égypte',
                'description' => 'Découvrir 2 artworks et résoudre l’énigme finale.',
            ]
        ];

        return $this->render('mission/list.html.twig', [
            'missions' => $missions,
        ]);
    }

    #[Route('/mission/{id}', name: 'mission_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $mission = [
            'id' => $id,
            'title' => 'Mission Égypte',
            'description' => 'Une mission simple avec deux artworks.',
            'finalQuestion' => 'Quel thème relie les deux œuvres ?',
        ];

        $artworks = [
            [
                'id' => 1,
                'title' => 'Statue du pharaon',
                'description' => 'Une grande statue représentant un souverain.',
                'displayOrder' => 1,
            ],
            [
                'id' => 2,
                'title' => 'Peinture funéraire',
                'description' => 'Une scène liée au monde des morts.',
                'displayOrder' => 2,
            ],
        ];

        return $this->render('mission/show.html.twig', [
            'mission' => $mission,
            'artworks' => $artworks,
        ]);
    }

    #[Route('/artwork/{id}', name: 'artwork_show', requirements: ['id' => '\d+'])]
    public function artwork(int $id): Response
    {
        $artworks = [
            1 => [
                'id' => 1,
                'title' => 'Statue du pharaon',
                'description' => 'Une grande statue représentant un souverain.',
                'question' => 'Qui est représenté dans cette œuvre ?',
                'choices' => [
                    'Un pharaon',
                    'Un empereur romain',
                    'Un dieu grec',
                ],
                'hint' => 'Cherche un personnage lié au pouvoir dans l’Égypte antique.',
            ],
            2 => [
                'id' => 2,
                'title' => 'Peinture funéraire',
                'description' => 'Une scène liée au monde des morts.',
                'question' => 'À quoi servait cette œuvre ?',
                'choices' => [
                    'À décorer une place publique',
                    'À accompagner un rituel funéraire',
                    'À représenter un marché',
                ],
                'hint' => 'Pense au rôle spirituel de l’œuvre.',
            ],
        ];

        if (!isset($artworks[$id])) {
            throw $this->createNotFoundException('Artwork introuvable.');
        }

        return $this->render('mission/artwork.html.twig', [
            'artwork' => $artworks[$id],
        ]);
    }
}
