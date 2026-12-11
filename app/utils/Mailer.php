<?php

namespace app\utils;

use PHPMailer\PHPMailer\PHPMailer;

class Mailer
{
    private array $config;
    private string $appUrl;

    public function __construct(array $config, string $appUrl)
    {
        $this->config = $config;
        $this->appUrl = rtrim($appUrl, '/');
    }

    public function sendResetLink(string $destinataire, string $token): void
    {
        $lien = $this->appUrl
            . '/auth/reinitialiser-mot-de-passe?token='
            . urlencode($token);

        $mail = new PHPMailer(true);
        $mail->isSMTP();

        $mail->Host = $this->config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $this->config['username'];
        $mail->Password = $this->config['password'];
        $mail->Port = (int) $this->config['port'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom(
            $this->config['from_email'],
            $this->config['from_name']
        );
        $mail->addAddress($destinataire);
        $mail->Subject = 'Réinitialisation de votre mot de passe';
        $mail->isHTML(true);
        $lienHtml = htmlspecialchars($lien, ENT_QUOTES, 'UTF-8');
        $mail->Body = '
            <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
            <p>
                <a href="' . $lienHtml . '">
                    Choisir un nouveau mot de passe
                </a>
            </p>
            <p>Ce lien expire dans une heure.</p>
        ';
        $mail->AltBody =
            "Pour choisir un nouveau mot de passe, ouvrez ce lien : $lien";
        $mail->send();
    }
}