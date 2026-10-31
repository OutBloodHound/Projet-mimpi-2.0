<?php

namespace App\Controller;

use App\Entity\Adresse;
use App\Entity\Commande;
use App\Entity\User;
use App\Service\CommandeService;
use App\Service\PanierService;
use Doctrine\ORM\EntityManagerInterface;
use Stripe\StripeClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/commande')]
#[IsGranted('ROLE_USER')]
final class CommandeController extends AbstractController
{
    public function __construct(
        private CommandeService $commandeService,
        private PanierService $panierService,
        private StripeClient $stripe
    ) {}

    #[Route(name: 'app_commande_index', methods: ['GET'])]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('commande/index.html.twig', [
            'commande' => $user->getCommandes(),
        ]);
    }

    #[Route('/new', name: 'app_commande_new', methods: ['GET'])]
    public function new(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $panier = $this->panierService->getOrCreatePanier($user);

        if ($panier->getPanierProduits()->isEmpty()) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('app_produit_index');
        }

        return $this->render('commande/new.html.twig', [
            'panier' => $panier,
            'adresses' => $user->getAdresses(),
        ]);
    }

    #[Route('/paiement', name: 'app_commande_paiement', methods: ['POST'])]
    public function paiement(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $panier = $this->panierService->getOrCreatePanier($user);

        if ($panier->getPanierProduits()->isEmpty()) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('app_commande_new');
        }

        $adresseId = $request->request->get('adresse_id');
        $adresse = $em->getRepository(Adresse::class)->find($adresseId);

        if (!$adresse || $adresse->getUser() !== $user) {
            $this->addFlash('error', 'Adresse invalide.');
            return $this->redirectToRoute('app_commande_new');
        }

        $lineItems = [];
        foreach ($panier->getPanierProduits() as $pp) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => ['name' => $pp->getProduit()->getNom()],
                    'unit_amount' => (int) round((float) $pp->getProduit()->getPrix() * 100),
                ],
                'quantity' => $pp->getQuantite(),
            ];
        }

        $session = $this->stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $this->generateUrl('app_commande_success', [
                'adresse_id' => $adresse->getId(),
            ], 0) . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $this->generateUrl('app_commande_new', [], 0),
        ]);

        return $this->redirect($session->url);
    }

    #[Route('/success', name: 'app_commande_success', methods: ['GET'])]
    public function success(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $sessionId = $request->query->get('session_id');
        if (!$sessionId) {
            $this->addFlash('error', 'Paiement non confirmé.');
            return $this->redirectToRoute('app_commande_new');
        }

        try {
            $session = $this->stripe->checkout->sessions->retrieve($sessionId);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            $this->addFlash('error', 'Session de paiement invalide.');
            return $this->redirectToRoute('app_commande_new');
        }

        if ($session->payment_status !== 'paid') {
            $this->addFlash('error', 'Paiement non confirmé.');
            return $this->redirectToRoute('app_commande_new');
        }

        $adresseId = $request->query->get('adresse_id');
        $adresse = $em->getRepository(Adresse::class)->find($adresseId);

        if (!$adresse || $adresse->getUser() !== $user) {
            $this->addFlash('error', 'Adresse invalide.');
            return $this->redirectToRoute('app_commande_new');
        }

        try {
            $commande = $this->commandeService->createFromPanier($user, $adresse);
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
            return $this->redirectToRoute('app_commande_new');
        }

        $commande->setStatut('payee');
        $em->flush();

        $this->addFlash('success', 'Paiement effectué, merci pour votre commande !');
        return $this->redirectToRoute('app_commande_show', ['id' => $commande->getId()]);
    }

    #[Route('/{id}', name: 'app_commande_show', methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $commande = $em->getRepository(Commande::class)->find($id);

        if (!$commande || $commande->getUser() !== $user) {
            throw $this->createNotFoundException('Commande introuvable.');
        }

        return $this->render('commande/show.html.twig', [
            'commande' => $commande,
        ]);
    }
}