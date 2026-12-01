<?php

namespace App\Controller;

use App\Entity\Sport;
use App\Repository\SportRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sport')]
final class SportController extends AbstractController
{
    #[Route('/', name: 'app_sport_index', methods: ['GET'])]
    public function index(SportRepository $sportRepository): Response
    {
        return $this->render('sport/index.html.twig', [
            'sports' => $sportRepository->findAll(),
        ]);
    }

    // {id} est utilisé par Symfony pour retrouver automatiquement l'objet Sport
    #[Route('/{id}', name: 'app_sport_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Sport $sport): Response
    {
        return $this->render('sport/show.html.twig', [
            'sport' => $sport,
        ]);
    }

    // Même page, mais le sport est retrouvé grâce à son slug
    #[Route('/slug/{slug}', name: 'app_sport_show_slug', methods: ['GET'])]
    public function showBySlug(
        #[MapEntity(mapping: ['slug' => 'slug'])] Sport $sport
    ): Response {
        return $this->render('sport/show.html.twig', [
            'sport' => $sport,
        ]);
    }

    #[Route('/new', name: 'app_sport_new', methods: ['GET', 'POST'])]
    public function new(): Response
    {
        return new Response("Création d'un sport");
    }

    #[Route('/{id}/edit', name: 'app_sport_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id): Response
    {
        return new Response("Mise à jour d'un sport");
    }

    #[Route('/{id}/delete', name: 'app_sport_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id): Response
    {
        return new Response("Suppression d'un sport");
    }
}