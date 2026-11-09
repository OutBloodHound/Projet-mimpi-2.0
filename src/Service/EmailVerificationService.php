<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;


class EmailVerificationService {

    public function __construct(
        private UrlGeneratorInterface $uriGenerator,
        private UriSigner $uriSigner,
        private MailerInterface $mailer,
    ) {}
    
    public function sendEmailVerification(User $user): void
    {
        $url = $this->uriGenerator->generate('app_verify_email',
            ['id' => $user->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        $signedUrl = $this->uriSigner->sign($url, new \DateInterval('PT1H')); // URL signée avec une durée de validité d'une heure

        $email = (new TemplatedEmail())
            ->to($user->getEmail())
            ->subject('Confirmez votre adresse email')
            ->htmlTemplate('email/verify.html.twig')
            ->context([
                'user' => $user,
                'verificationUrl' => $signedUrl,
                'expiresInHours' => 1, // Durée de validité en heures
        ]);

        $this->mailer->send($email);
    }
}