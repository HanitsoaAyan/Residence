<?php
// App/Core/MailSender.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailSender
{
    private $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configurerMailer();
    }

    private function configurerMailer()
    {
        try {
            // Configuration SMTP (à adapter avec vos paramètres)
            $this->mailer->isSMTP();
            $this->mailer->Host = 'smtp.gmail.com';
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = 'votre-email@gmail.com'; // À modifier
            $this->mailer->Password = 'votre-mot-de-passe'; // À modifier
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = 587;
            
            $this->mailer->setFrom('no-reply@avotra-residence.com', 'The Avotra Residence');
            $this->mailer->isHTML(true);
            $this->mailer->CharSet = 'UTF-8';
        } catch (Exception $e) {
            // Log l'erreur
        }
    }

    public function envoyerFacture($details, $facture)
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();

            $this->mailer->addAddress($details['Email'], $details['Prenom'] . ' ' . $details['Nom']);
            $this->mailer->Subject = 'Votre facture The Avotra Residence - ' . $facture['Reference'];

            $body = $this->genererEmailFacture($details, $facture);
            $this->mailer->Body = $body;

            if (file_exists($facture['Chemin_fichier'])) {
                $this->mailer->addAttachment(
                    $facture['Chemin_fichier'],
                    'facture_' . $facture['Reference'] . '.pdf'
                );
            }

            return $this->mailer->send();
        } catch (Exception $e) {
            return false;
        }
    }

    private function genererEmailFacture($details, $facture)
    {
        $nom_client = $details['Prenom'] . ' ' . $details['Nom'];
        $montant = number_format($details['Montant'], 0, ',', ' ');
        $date_facture = date('d/m/Y', strtotime($facture['Date']));

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { border-bottom: 2px solid #c9a84c; padding-bottom: 15px; }
        .header h1 { color: #c9a84c; font-family: Georgia, serif; }
        .content { padding: 20px 0; }
        .info { background: #f9f6f0; padding: 15px; border-radius: 4px; margin: 15px 0; }
        .montant { font-size: 24px; font-weight: bold; color: #c9a84c; }
        .footer { border-top: 1px solid #eee; padding-top: 15px; font-size: 12px; color: #999; text-align: center; }
        .badge { display: inline-block; padding: 6px 16px; background: #c9a84c; color: #fff; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>The Avotra Residence</h1>
            <p>Confirmation de paiement</p>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{$nom_client}</strong>,</p>
            
            <p>Nous vous confirmons la reception de votre paiement.</p>
            
            <div class="info">
                <p><strong>Facture :</strong> {$facture['Reference']}</p>
                <p><strong>Date :</strong> {$date_facture}</p>
                <p><strong>Mode de paiement :</strong> {$details['Mode_paiement']}</p>
                <p><strong>Montant :</strong> <span class="montant">{$montant} Ar</span></p>
                <p><strong>Reservation :</strong> #{$details['Id_reservation']}</p>
            </div>
            
            <p>Vous trouverez en piece jointe votre facture au format PDF.</p>
            
            <p style="margin-top: 20px;">
                <span class="badge">Paiement confirme</span>
            </p>
            
            <p style="margin-top: 20px; color: #666;">
                Merci de votre confiance.
            </p>
        </div>
        
        <div class="footer">
            <p>The Avotra Residence</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
}