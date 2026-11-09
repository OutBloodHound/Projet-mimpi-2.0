4. Validation de l'email (prérequis)
Dans RegistrationFormType.php, remplacer ->add('email') par EmailType + contraintes :
->add('email', EmailType::class, [
    'constraints' => [
        new NotBlank(),
        new Email(),
    ],
])
Sans ça, un email comme abc sera rejeté par la vérification mais pourrait provoquer une erreur SMTP avant.
5. Service d'envoi
Créer src/Service/EmailVerificationService.php :
public function sendVerificationEmail(User $user): void
{
    $url = $this->urlGenerator->generate(
        'app_verify_email',
        ['id' => $user->getId()],
        UrlGeneratorInterface::ABSOLUTE_URL
    );

    $signedUrl = $this->uriSigner->sign($url, new \DateInterval('PT24H'));

    $email = (new TemplatedEmail())
        ->to($user->getEmail())
        ->subject('Confirmez votre adresse email — MIMPI')
        ->htmlTemplate('emails/verify_email.html.twig')
        ->context([
            'user' => $user,
            'verificationUrl' => $signedUrl,
            'expiresInHours' => 24,
        ]);

    $this->mailer->send($email);
}
UriSigner::sign($url, $expiration) et verify() existent bien dans ta version (vérifié dans vendor/symfony/http-foundation/UriSigner.php). L'expiration est incluse dans l'URL signée. L'expéditeur vient déjà de mailer.yaml (MAILER_FROM).
6. Inscription
Dans RegistrationController.php :
- injecter EmailVerificationService
- après flush(), appeler $verificationService->sendVerificationEmail($user)
- supprimer return $security->login(...)
- rediriger vers une nouvelle page app_registration_check_email avec un flash
- idéalement try/catch (TransportExceptionInterface) pour ne pas faire un 500 si Mailpit/SMTP est arrêté
Nouvelle route :
#[Route('/register/check-email', name: 'app_registration_check_email')]
public function checkEmail(): Response
→ template registration/check_email.html.twig.
7. Route de vérification
Créer src/Controller/VerifyEmailController.php :
#[Route('/verify/email/{id<\d+>}', name: 'app_verify_email', methods: ['GET'])]
public function verify(
    int $id,
    Request $request,
    UserRepository $users,
    UriSigner $uriSigner,
    EntityManagerInterface $em
): Response
Logique :
1. $uriSigner->verify($request) dans un try/catch :
- ExpiredSignedUriException → flash « Ce lien a expiré » + redirect login
- SignedUriException → flash « Lien invalide » + redirect login
2. $user = $users->find($id) → 404 si absent
3. si déjà vérifié → flash info + redirect login
4. sinon setIsVerified(true), setVerifiedAt(new \DateTimeImmutable()), flush()
5. flash succès + redirect app_login
La route reste publique : security.yaml ne protège que /admin et /profile.
8. Bloquer la connexion avant vérification
Créer src/Security/UserChecker.php :
final class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        if ($user instanceof User && !$user->isVerified()) {
            throw new CustomUserMessageAccountStatusException(
                'Veuillez confirmer votre adresse email avant de vous connecter.'
            );
        }
    }

    public function checkPostAuth(UserInterface $user): void {}
}
Dans config/packages/security.yaml, firewall main :
user_checker: App\Security\UserChecker
9. Templates
- templates/emails/verify_email.html.twig : bouton « Confirmer mon email », lien de secours, mention des 24 h.
- templates/registration/check_email.html.twig : « Un email a été envoyé à … », lien vers login, bouton « Renvoyer l'email ».
- Optionnel : ajouter un lien « Renvoyer l'email de vérification » dans security/login.html.twig.
10. Renvoi de l'email (recommandé)
Route app_resend_verification (GET/POST) :
- formulaire email + CSRF
- réponse toujours neutre : « Si un compte existe et n'est pas vérifié, un email a été envoyé »
- si user existe et !isVerified() → renvoyer via le service
- si déjà vérifié → même message neutre
11. Messenger / envoi réel
Actuellement messenger.yaml:21 route les emails en async. Pour voir les mails en dev sans lancer de worker, ajouter le transport sync et le routing dev/test :
transports:
    sync: 'sync://'
Puis :
when@dev:
    framework:
        messenger:
            routing:
                Symfony\Component\Mailer\Messenger\SendEmailMessage: sync

when@test:
    framework:
        messenger:
            routing:
                Symfony\Component\Mailer\Messenger\SendEmailMessage: sync
Sinon, lancer php bin/console messenger:consume async -vv et garder Mailpit actif.
12. Vérifications manuelles
php bin/console cache:clear
php bin/console doctrine:migrations:migrate
php bin/console mailer:test toi@exemple.fr
Puis :
1. inscription avec test@exemple.fr → email visible sur http://localhost:8025
2. connexion avant clic → refusée
3. clic sur le lien → compte vérifié
4. connexion → OK
5. URL avec _hash modifié → refusée
Choix par défaut que je propose
- lien valable 24 h
- connexion bloquée tant que l'email n'est pas vérifié
- comptes existants marqués vérifiés via migration
- renvoi d'email inclus
- implémentation manuelle, sans nouveau bundle
Confirme ces choix (ou dis-moi ce que tu changes) et je passe à l'implémentation