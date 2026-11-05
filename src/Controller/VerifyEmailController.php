<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\ExpiredSignedUriException;
use Symfony\Component\HttpFoundation\Exception\SignedUriException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Attribute\Route;

class VerifyEmailController extends AbstractController
{
    #[Route('/verify/email/{id<\d+>}', name: 'app_verify_email', methods: ['GET'])]
    public function verify(
        int $id,
        Request $request,
        UserRepository $users,
        UriSigner $uriSigner,
        EntityManagerInterface $em
    ): Response {
        try {
            $uriSigner->verify($request);
        } catch (ExpiredSignedUriException) {
            $this->addFlash('error', 'Ce lien de vérification a expiré. Veuillez en demander un nouveau.');
            return $this->redirectToRoute('app_login');
        } catch (SignedUriException) {
            $this->addFlash('error', 'Lien de vérification invalide.');
            return $this->redirectToRoute('app_login');
        }

        $user = $users->find($id);
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        if ($user->isVerified()) {
            $this->addFlash('info', 'Votre adresse email est déjà confirmée.');
            return $this->redirectToRoute('app_login');
        }

        $user->setIsVerified(true);
        $user->setVerifiedAt(new \DateTimeImmutable());
        $em->flush();

        $this->addFlash('success', 'Votre adresse email a été confirmée. Vous pouvez vous connecter.');
        return $this->redirectToRoute('app_login');
    }
}