<?php

namespace App\Tests\Unit\Service;

use App\Entity\Panier;
use App\Entity\PanierProduit;
use App\Entity\Produit;
use App\Entity\User;
use App\Service\PanierService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Exception\BusinessException;

class PanierServiceTest extends TestCase
{
    private PanierService $panierService;
    private EntityManagerInterface&MockObject $em;

    protected function setUp(): void
    {
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->panierService = new PanierService($this->em);
    }

    // test de la méthode getOrCreatePanier
    public function testGetOrCreatePanierCreatesNewPanierIfNone(): void
    {
        $user = new User();
        // user sans panier → doit en créer un

        $this->em->expects($this->once())->method('persist');
        $this->em->expects($this->once())->method('flush');

        $panier = $this->panierService->getOrCreatePanier($user);

        $this->assertInstanceOf(Panier::class, $panier);
        $this->assertSame($user, $panier->getUser());
    }

    // test de la méthode getOrCreatePanier quand le panier existe déjà
    public function testGetOrCreatePanierReturnsExistingPanier(): void
    {
        $user = new User();
        $panier = new Panier();
        $panier->setUser($user);
        $user->setPanier($panier);

        // Aucun persist ni flush ne doit être appelé
        $this->em->expects($this->never())->method('persist');
        $this->em->expects($this->never())->method('flush');

        $result = $this->panierService->getOrCreatePanier($user);

        $this->assertSame($panier, $result);
    }

    // test de la méthode addProduit
    public function testAddProduitThrowsExceptionIfStockInsuffisant(): void
    {
        $user = new User();
        $panier = new Panier();
        $panier->setUser($user);
        $user->setPanier($panier);

        $produit = new Produit();
        $produit->setStock(2);

        $this->expectException(BusinessException::class);
        $this->expectExceptionMessageMatches('/Stock insuffisant/');

        $this->panierService->addProduit($user, $produit, 5); // demande 5, stock = 2
    }

    // Test que si le produit est déjà dans le panier, la quantité est incrémentée
    public function testAddProduitIncrementeQuantiteSiProduitDejaPresent(): void
    {
        $user = new User();
        $panier = new Panier();
        $panier->setUser($user);
        $user->setPanier($panier);

        $produit = new Produit();
        $produit->setStock(10);

        // Produit déjà dans le panier avec quantité 2
        $ligne = new PanierProduit();
        $ligne->setProduit($produit);
        $ligne->setQuantite(2);
        $ligne->setPanier($panier);
        $panier->addPanierProduit($ligne);

        $this->em->expects($this->once())->method('flush');

        $this->panierService->addProduit($user, $produit, 3);

        // La quantité doit être 2 + 3 = 5
        $this->assertEquals(5, $ligne->getQuantite());
    }

    // Test que si le produit n'est pas dans le panier, une nouvelle ligne est créée
    public function testAddProduitCreeLignesSiProduitNonPresent(): void
    {
        $user = new User();
        $panier = new Panier();
        $panier->setUser($user);
        $user->setPanier($panier);

        $produit = new Produit();
        $produit->setStock(10);

        $this->em->expects($this->once())->method('persist');
        $this->em->expects($this->once())->method('flush');

        $this->panierService->addProduit($user, $produit, 2);

        // Le panier doit maintenant contenir 1 ligne
        $this->assertCount(1, $panier->getPanierProduits());
        $this->assertEquals(2, $panier->getPanierProduits()->first()->getQuantite());
    }

    // test de la méthode removeProduit
    public function testRemoveProduitAppelleEmRemoveEtFlush(): void
    {
        $panierProduit = new PanierProduit();

        $this->em->expects($this->once())->method('remove')->with($panierProduit);
        $this->em->expects($this->once())->method('flush');

        $this->panierService->removeProduit($panierProduit);
    }


    // test de la méthode updateQuantite
    public function testUpdateQuantiteSupprimeLeLinesSiQuantiteZero(): void
    {
        $produit = new Produit();
        $produit->setStock(10);

        $panierProduit = new PanierProduit();
        $panierProduit->setProduit($produit);
        $panierProduit->setQuantite(3);

        $this->em->expects($this->once())->method('remove');
        $this->em->expects($this->once())->method('flush');

        $this->panierService->updateQuantite($panierProduit, 0);
    }

    // test que la quantité est mise à jour si elle est supérieure à zéro
    public function testUpdateQuantiteMetAJourLaQuantite(): void
    {
        $produit = new Produit();
        $produit->setStock(10);

        $panierProduit = new PanierProduit();
        $panierProduit->setProduit($produit);
        $panierProduit->setQuantite(2);

        $this->em->expects($this->once())->method('flush');

        $this->panierService->updateQuantite($panierProduit, 5);

        $this->assertEquals(5, $panierProduit->getQuantite());
    }
}