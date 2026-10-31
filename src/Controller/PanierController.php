<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Entity\User;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\PanierProduit;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Service\PanierService;
use App\Exception\BusinessException;

#[Route('/panier')]
class PanierController extends AbstractController
{
    public function __construct(private PanierService $panierService){}

    //Ajoute un produit au panier de l'utilisateur.
    #[Route('/add/{id}', name: 'panier_add', methods: ['POST'])]
    public function add(Produit $produit, Request $request): Response{
        $user = $this->getUser();
        if (!$user instanceof User){
            throw $this->createAccessDeniedException();
        }

        //Récupère la quantité depuis le formulaire, par défaut 1 si non spécifiée
        $quantite = (int) $request->request->get('quantite', 1);

        // Appelle le service pour ajouter le produit au panier
        try{
            $this->panierService->addProduit($user, $produit, $quantite);
            $this->addFlash('success', 'Produit ajouté au panier.');
        } catch (BusinessException $e) {
            $this->addFlash('error', $e->getMessage());
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur inattendue est survenue.');
        }
        
        return $this->redirectToRoute('app_produit_show', ['id' => $produit->getId()]);
        }

    // Affiche le contenu du panier de l'utilisateur connecté
    #[Route(name:'panier_show', methods: ['GET'])]
    public function show(): Response{
        $user = $this->getUser();
        if (!$user instanceof User){
            throw $this->createAccessDeniedException();
        } 
        $panier = $this->panierService->getOrCreatePanier($user);

        return $this->render('panier/show.html.twig', 
            ['panier' => $panier]);
    }

    // Met à jour la quantité d'un produit dans le panier
    #[Route('/update/{id}', name: 'panier_update', methods: ['POST'])]
    public function update(PanierProduit $panierProduit, Request $request): Response {
        $user = $this->getUser();
        if(!$user instanceof User){
            throw $this->createAccessDeniedException();
        }
        if($panierProduit->getPanier()->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }
        // Récupère la nouvelle quantité depuis le formulaire
        $quantite = (int) $request->request->get('quantite', 1);
        try {
            $this->panierService->updateQuantite($panierProduit, $quantite);
            $this->addFlash('success', 'Quantité mise à jour.');
        } catch (BusinessException $e) {
            $this->addFlash('error', $e->getMessage());
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur inattendue est survenue.');
        }
        return $this->redirectToRoute('panier_show');
    }

    // Supprime un produit du panier de l'utilisateur
    #[Route('/remove/{id}', name: 'panier_remove', methods: ['POST'])]
    public function remove(PanierProduit $panierProduit): Response{
        $user = $this->getUser();
        if (!$user instanceof User){
            throw $this->createAccessDeniedException();
        }
        if ($panierProduit->getPanier()->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $this->panierService->removeProduit($panierProduit);

        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('panier_show');
    }

    // Vide le panier de l'utilisateur connecté
    #[Route('/clear', name: 'panier_clear', methods: ['POST'])]
    public function clear(): Response{
        $user = $this->getUser();
        if(!$user instanceof User){
            throw $this->createAccessDeniedException();
        }

        $this->panierService->clearPanier($user);
        $this->addFlash('success','Panier vidé.');
        return $this->redirectToRoute('panier_show');
    }
}