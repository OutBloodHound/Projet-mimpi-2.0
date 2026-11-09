<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Service\EmailVerificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EmailVerificationService $verificationService, EntityManagerInterface $entityManager): Response{
        
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            // hachage du mot de passe avant de le stocker dans la base de données
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $user->setIsVerified(false); // l'utilisateur n'est pas encore vérifié

            $entityManager->persist($user);
            $entityManager->flush();

            try {
                $verificationService->sendEmailVerification($user);
                $this->addFlash('success', 'Un email de vérification vous a été envoyé.');
            } catch (TransportExceptionInterface) {
                // Gérer l'erreur d'envoi d'email ici, par exemple en affichant un message d'erreur à l'utilisateur
                $this->addFlash('error', 'L\'envoi de l\'email de vérification a échoué. Veuillez réessayer plus tard.');
            }

            $request->getSession()->set('registration_email', $user->getEmail());

            return $this->redirectToRoute('app_registration_check_email');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    #[Route('/register/check-email', name: 'app_registration_check_email')]
    public function checkEmail(Request $request): Response
    {
       return $this->render('registration/check_email.html.twig', [
        'email' => $request->getSession()->remove('registration_email'),
        ]);
    }

}
