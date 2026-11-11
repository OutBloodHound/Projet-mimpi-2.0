<?php

namespace App\Service;

use App\Entity\Produit;
use App\Entity\User;
use App\Entity\Panier;
use App\Entity\PanierProduit;
use Doctrine\ORM\EntityManagerInterface;
use App\Exception\BusinessException;

class PanierService
{
    public function __construct(private EntityManagerInterface $em)
    {}

    public function getOrCreatePanier(User $user): Panier{
        $panier = $user->getPanier();
        if(!$panier){
            $panier = new Panier();
            $panier->setUser($user);
            $this->em->persist($panier);
            $this->em->flush();
        }
        return $panier;
    }

    //Ajoute un produit au panier d'un utilisateur
    public function addProduit(User $user, Produit $produit, int $quantite): void {
        // Récupère le panier existant de l'utilisateur ou en crée un nouveau s'il n'en a pas
        $panier = $this->getOrCreatePanier($user);

        // Contrôle de gestion : vérification de la disponibilité du stock
        if ($produit->getStock() < $quantite) {
            throw new BusinessException('Stock insuffisant');
        }

        // Parcourt les articles déjà présents dans le panier
        foreach ($panier->getPanierProduits() as $panierProduit) {
            // Si le produit est déjà présent dans le panier, on incrémente simplement la quantité
            if ($panierProduit->getProduit() === $produit) {
                $panierProduit->setQuantite($panierProduit->getQuantite() + $quantite);
                $this->em->flush(); // Sauvegarde la modification en BDD
                return; // Fin de la méthode après mise à jour
            }
        }

        // Si le produit n'était pas encore dans le panier, on crée une nouvelle entité de liaison PanierProduit
        $panierProduit = new PanierProduit();
        $panierProduit->setProduit($produit);
        $panierProduit->setQuantite($quantite);
        $panier->addPanierProduit($panierProduit);

        // Préparation et enregistrement en base de données via Doctrine
        $this->em->persist($panierProduit);
        $this->em->flush();
    }

    public function updateQuantite(PanierProduit $panierProduit, int $quantite): void{

        // Si la quantité demandée est inférieure ou égale à 0, on supprime l'article du panier
        if ($quantite <= 0) {
            $this->removeProduit($panierProduit);
            return;
        }

        // Récupère le stock réel du produit (0 si stock null)
        $stock = $panierProduit->getProduit()?->getStock() ?? 0;

         // Refuse une quantité supérieure au stock disponible
        if ($quantite > $stock) {
            throw new BusinessException(
                sprintf('Stock insuffisant : il reste %d article(s) disponible(s).', $stock)
            );
        }


        // Sinon, on met à jour la quantité et on enregistre en BDD
        $panierProduit->setQuantite($quantite);
        $this->em->flush();
    }


    //Supprime une ligne d'article du panier.
    public function removeProduit(PanierProduit $panierProduit): void {
        $this->em->remove($panierProduit); // Marque l'entité pour suppression
        $this->em->flush(); // Exécute la requête DELETE en BDD
    }


    //Vide l'intégralité du panier d'un utilisateur.
    public function clearPanier(User $user): void {
        $panier = $user->getPanier();
        
        // Si l'utilisateur n'a pas de panier actif, on arrête le traitement
        if (!$panier) return;

        // Supprime chaque ligne de produit liée au panier
        foreach ($panier->getPanierProduits() as $pp) {
            $this->em->remove($pp);
        }

        // Applique les suppressions en une seule transaction SQL
        $this->em->flush();
    }
}
