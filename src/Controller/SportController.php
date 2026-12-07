<?php

namespace App\Controller;

use App\Entity\Sport;
use App\Repository\SportRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\SportType; 
use Cocur\Slugify\SlugifyInterface; 
use Doctrine\ORM\EntityManagerInterface; 
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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
    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_sport_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SlugifyInterface $slugify): Response
    {
        $sport = new Sport();
        $sport->setCreatedAt(new \DateTimeImmutable());
        $form = $this->createForm(SportType::class, $sport);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $sport->setSlug($slugify->slugify($sport->getDescription()));
            $em->persist($sport);
            $em->flush();
            $this->addFlash('success', 'Le sport ' . $sport->getNom() . ' a bien été créé');
            return $this->redirectToRoute('app_sport_index');
        }
        return $this->render('sport/new.html.twig', ['form' => $form]);
    }
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_sport_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Sport $sport, EntityManagerInterface $em, SlugifyInterface $slugify): Response
    {
        $form = $this->createForm(SportType::class, $sport);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $sport->setSlug($slugify->slugify($sport->getDescription()));
            $em->flush();
            $this->addFlash('success', 'Le sport ' . $sport->getNom() . ' a bien été modifié');
            return $this->redirectToRoute('app_sport_show', ['id' => $sport->getId()]);
        }
        return $this->render('sport/edit.html.twig', ['sport' => $sport, 'form' => $form]);
    }
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/delete', name: 'app_sport_delete', requirements: ['id' => '\d+'])]
    public function delete(Sport $sport, EntityManagerInterface $em): Response
    {
        $em->remove($sport);
        $em->flush();
        $this->addFlash('success', 'Le sport ' . $sport->getNom() . ' a bien été supprimé');
        return $this->redirectToRoute('app_sport_index');
    }
}