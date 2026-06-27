<?php
/**
 * email_helper.php
 * Fonctions d'envoi d'email pour les confirmations de réservation.
 * Utilise PHPMailer en SMTP via Gmail.
 */

require_once __DIR__ . '/config_email.php';
require_once __DIR__ . '/../lib/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../lib/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../lib/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Crée et configure une instance PHPMailer prête à l'emploi (SMTP Gmail).
 */
function creerMailer(): PHPMailer {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = GMAIL_ADRESSE;
    $mail->Password = GMAIL_MOT_DE_PASSE_APP;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom(GMAIL_ADRESSE, NOM_EXPEDITEUR);
    return $mail;
}

/**
 * Envoie l'email de confirmation de réservation au CLIENT.
 * Ne lève jamais d'exception : retourne simplement true/false,
 * pour ne jamais bloquer le parcours de réservation en cas d'échec d'envoi.
 */
function envoyerEmailConfirmationClient(array $reservation, array $chambre, array $client): bool {
    try {
        $mail = creerMailer();
        $mail->addAddress($client['email'], $client['prenom'] . ' ' . $client['nom']);
        $mail->isHTML(true);
        $mail->Subject = 'Confirmation de votre réservation — Hotel Confort';

        $nuits = (new DateTime($reservation['date_arrivee']))->diff(new DateTime($reservation['date_depart']))->days;

        $mail->Body = "
            <div style='font-family: Segoe UI, Arial, sans-serif; max-width: 560px; margin: 0 auto;'>
                <h2 style='color: #1a3c34;'>Merci pour votre réservation, {$client['prenom']} !</h2>
                <p>Votre demande de réservation a bien été enregistrée. Voici le récapitulatif :</p>
                <table style='width:100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr><td style='padding:8px; color:#6b7470;'>Chambre</td><td style='padding:8px; font-weight:bold;'>{$chambre['nom']}</td></tr>
                    <tr><td style='padding:8px; color:#6b7470;'>Arrivée</td><td style='padding:8px;'>" . date('d/m/Y', strtotime($reservation['date_arrivee'])) . "</td></tr>
                    <tr><td style='padding:8px; color:#6b7470;'>Départ</td><td style='padding:8px;'>" . date('d/m/Y', strtotime($reservation['date_depart'])) . "</td></tr>
                    <tr><td style='padding:8px; color:#6b7470;'>Nuits</td><td style='padding:8px;'>{$nuits}</td></tr>
                    <tr><td style='padding:8px; color:#6b7470;'>Total</td><td style='padding:8px; font-weight:bold; color:#1a3c34;'>" . number_format($reservation['prix_total'], 0, ',', ' ') . " FCFA</td></tr>
                </table>
                <p>Votre réservation est actuellement <strong>en attente de confirmation</strong> par notre équipe. Vous recevrez une notification dès qu'elle sera validée.</p>
                <p style='margin-top:30px; color:#6b7470; font-size:0.85rem;'>Hotel Confort — Lomé, Togo</p>
            </div>
        ";
        $mail->AltBody = "Merci pour votre réservation. Chambre : {$chambre['nom']}, du {$reservation['date_arrivee']} au {$reservation['date_depart']}, total : " . number_format($reservation['prix_total'], 0, ',', ' ') . " FCFA.";

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log('Erreur envoi email client : ' . $e->getMessage());
        return false;
    }
}

/**
 * Envoie l'email de notification de nouvelle réservation à l'ADMIN.
 */
function envoyerEmailNotificationAdmin(array $reservation, array $chambre, array $client): bool {
    try {
        $mail = creerMailer();
        $mail->addAddress(EMAIL_ADMIN_NOTIFICATION, 'Admin Hotel Confort');
        $mail->isHTML(true);
        $mail->Subject = 'Nouvelle réservation — ' . $chambre['nom'];

        $mail->Body = "
            <div style='font-family: Segoe UI, Arial, sans-serif; max-width: 560px; margin: 0 auto;'>
                <h2 style='color: #0f2540;'>Nouvelle réservation reçue</h2>
                <table style='width:100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr><td style='padding:8px; color:#677183;'>Client</td><td style='padding:8px; font-weight:bold;'>{$client['prenom']} {$client['nom']}</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Email</td><td style='padding:8px;'>{$client['email']}</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Téléphone</td><td style='padding:8px;'>" . ($client['telephone'] ?: '—') . "</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Chambre</td><td style='padding:8px; font-weight:bold;'>{$chambre['nom']}</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Arrivée</td><td style='padding:8px;'>" . date('d/m/Y', strtotime($reservation['date_arrivee'])) . "</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Départ</td><td style='padding:8px;'>" . date('d/m/Y', strtotime($reservation['date_depart'])) . "</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Total</td><td style='padding:8px; font-weight:bold; color:#0f2540;'>" . number_format($reservation['prix_total'], 0, ',', ' ') . " FCFA</td></tr>
                </table>
                <p>Connectez-vous à l'espace admin pour confirmer ou annuler cette réservation.</p>
            </div>
        ";
        $mail->AltBody = "Nouvelle réservation de {$client['prenom']} {$client['nom']} pour {$chambre['nom']}.";

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log('Erreur envoi email admin : ' . $e->getMessage());
        return false;
    }
}

/**
 * Envoie un message du formulaire de contact public à l'ADMIN.
 */
function envoyerEmailContact(string $nom, string $email, string $message): bool {
    try {
        $mail = creerMailer();
        $mail->addAddress(EMAIL_ADMIN_NOTIFICATION, 'Admin Hotel Confort');
        $mail->addReplyTo($email, $nom);
        $mail->isHTML(true);
        $mail->Subject = 'Nouveau message de contact — ' . $nom;

        $messageHtml = nl2br(htmlspecialchars($message));

        $mail->Body = "
            <div style='font-family: Segoe UI, Arial, sans-serif; max-width: 560px; margin: 0 auto;'>
                <h2 style='color: #0f2540;'>Nouveau message via le formulaire de contact</h2>
                <table style='width:100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr><td style='padding:8px; color:#677183;'>Nom</td><td style='padding:8px; font-weight:bold;'>" . htmlspecialchars($nom) . "</td></tr>
                    <tr><td style='padding:8px; color:#677183;'>Email</td><td style='padding:8px;'>" . htmlspecialchars($email) . "</td></tr>
                </table>
                <p style='color:#677183;'>Message :</p>
                <p style='background:#f5f6f8; padding:14px; border-radius:8px;'>{$messageHtml}</p>
                <p style='margin-top:20px; font-size:0.85rem; color:#677183;'>Tu peux répondre directement à cet email, la réponse partira à {$email}.</p>
            </div>
        ";
        $mail->AltBody = "Message de {$nom} ({$email}) : {$message}";

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log('Erreur envoi email contact : ' . $e->getMessage());
        return false;
    }
}
