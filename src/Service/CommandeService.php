<?php

namespace App\Service;


use App\Service\PanierService;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Adresse;
use App\Entity\User;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Exception\BusinessException;

class CommandeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PanierService $panierService
        )
    {}

    public function createFromPanier(User $user, Adresse $adresse): Commande {
        $panier = $user->getPanier();

        if($panier->getPanierProduits()->isEmpty() || $panier  === null){
            throw new BusinessException('Panier vide.');
        }

        $commande = new Commande;
        $commande->setUser($user);
        $commande->setAdresse($adresse);
        $commande->setDateCommande(new \DateTime());
        $commande->setStatut('en_attente');
        $commande->setNumero('CMD-' . uniqid());
        $commande->setPrix(0);
        $this->em->persist($commande);

        $total = 0;

        foreach($panier->getPanierProduits() as $panierProduit){
            $ligne = new LigneCommande;
            $ligne->setCommande($commande);
            $ligne->setProduit($panierProduit->getProduit());
            $ligne->setQuantite($panierProduit->getQuantite());
            $ligne->setPrixUnitaire($panierProduit->getProduit()->getPrix());

            $produit = $panierProduit->getProduit();
            $produit->setStock($produit->getStock() - $panierProduit->getQuantite());

            $total += $ligne->getPrixUnitaire() * $ligne->getQuantite();

            $this->em->persist($ligne);
        }
        $commande->setPrix($total);
        $this->em->flush();

        $this->panierService->clearPanier($user);
        return $commande;
    }
}
