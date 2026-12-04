<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;


class EmailService {
    public function __construct(private MailerInterface $mailer) {
        
    }

    // envoyer le mail avec le lien de confirmation du compte
    public function envoyerEmailConfirmation(string $to, string $urlConfirmation): void {
        $email = (new Email())
            ->from("gamehub@mail.com")
            ->to($to)
            ->subject("Verify your adress mail")
            ->html('<h1>Wlecome in Game Hub !</h1>
                    <p>To active your account click on this link below: </p>
                    <p><a href="' . htmlspecialchars($urlConfirmation, ENT_QUOTES, 'UTF-8') . '">Verify my account</a></p>');
        $this->mailer->send($email);

        
    }
}

?>