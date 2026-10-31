<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Adresse;
use App\Form\AdresseType;
use App\Repository\AdresseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Controller de gestion des adresses des utilisateurs.
 * Chaque utilisateur peut gérer ses propres adresses (CRUD).
 * L'admin peut lister toutes les adresses.
 */
#[Route('/adresse')]
final class AdresseController extends AbstractController
{
    /** Liste de toutes les adresses — accessible uniquement aux admins */
    #[IsGranted('ROLE_ADMIN')]
    #[Route(name: 'app_adresse_index', methods: ['GET'])]
    public function index(AdresseRepository $adresseRepository): Response
    {
        return $this->render('adresse/index.html.twig', [
            'adresses' => $adresseRepository->findAll(),
        ]);
    }

    /** Création d'une adresse rattachée à l'utilisateur connecté */
    #[IsGranted('ROLE_USER')]   // Accès réservé aux utilisateurs connectés
    #[Route('/new', name: 'app_adresse_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response{
        $user = $this->getUser();   // Récupère l'utilisateur connecté                         
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();                         
        }

        $adresse = new Adresse();
        $form = $this->createForm(AdresseType::class, $adresse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $adresse->setUser( // Associe l'adresse à l'utilisateur connecté
                $this->getUser()
            );
            $entityManager->persist($adresse);
            $entityManager->flush();    // Exécute le SQL

            return $this->redirectToRoute('app_user_show',  // Redirige vers la page profil utilisateur
                ['id' => $user->getId()],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('adresse/new.html.twig', [ // Sinon (GET initial ou formulaire invalide)
            'adresse' => $adresse,
            'form' => $form,
        ]);
    }

    /** Affichage d'une adresse — vérifie que l'utilisateur en est le propriétaire */
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_adresse_show', methods: ['GET'])]
    public function show(Adresse $adresse): Response
    {
        if ($adresse->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez consulter que votre propre profil.');
        }

        return $this->render('adresse/show.html.twig', [
            'adresse' => $adresse,
        ]);
    }

    /** Modification d'une adresse existante — propriétaire uniquement */
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_adresse_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Adresse $adresse, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ($adresse->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier que votre propre profil.');
        }

        $form = $this->createForm(AdresseType::class, $adresse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('adresse/edit.html.twig', [
            'adresse' => $adresse,
            'form' => $form,
        ]);
    }

    /** Suppression d'une adresse — propriétaire uniquement, protégé par CSRF */
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_adresse_delete', methods: ['POST'])]
    public function delete(Request $request, Adresse $adresse, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ($adresse->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier que votre propre profil.');
        }

        if ($this->isCsrfTokenValid('delete'.$adresse->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($adresse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_show', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);;
    }
}
