<?php

namespace App\Controller;

use App\Entity\Athlete;
use App\Form\AthleteType;
use App\Repository\AthleteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/athlete')]
final class AthleteController extends AbstractController
{
    #[Route(name: 'app_athlete_index', methods: ['GET'])]
    public function index(AthleteRepository $athleteRepository): Response
    {
        return $this->render('athlete/index.html.twig', [
            'athletes' => $athleteRepository->findAll(),
        ]);
    }
    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_athlete_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $athlete = new Athlete();
        $athlete->setCreatedAt(new \DateTimeImmutable());
        $athlete->setUpdatedAt(new \DateTimeImmutable());
        $form = $this->createForm(AthleteType::class, $athlete);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($athlete);
            $entityManager->flush();
            $this->addFlash('success', 'L\'athlete ' . $athlete->getNom() .' '. $athlete->getPrenom() . ' a bien été créé');
            return $this->redirectToRoute('app_athlete_show', ['id' => $athlete->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('athlete/new.html.twig', [
            'athlete' => $athlete,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_athlete_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Athlete $athlete): Response
    {
        return $this->render('athlete/show.html.twig', [
            'athlete' => $athlete,
        ]);
    }
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_athlete_edit',  requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Athlete $athlete, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AthleteType::class, $athlete);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $athlete->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();
            $this->addFlash('success', 'L\'athlete ' . $athlete->getNom() .' '. $athlete->getPrenom() . ' a bien été modifié');
            return $this->redirectToRoute('app_athlete_show', ['id' => $athlete->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('athlete/edit.html.twig', [
            'athlete' => $athlete,
            'form' => $form,
        ]);
    }
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}', name: 'app_athlete_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Athlete $athlete, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$athlete->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($athlete);
            $entityManager->flush();
        }
        $this->addFlash('success', 'L\'athlete ' . $athlete->getNom() .' '. $athlete->getPrenom() . ' a bien été supprimé');

        return $this->redirectToRoute('app_athlete_index', [], Response::HTTP_SEE_OTHER);
    }
}
