<?php
/**
 * contact.php (api)
 * Traite la soumission du formulaire de contact public.
 */
require_once 'config.php';
require_once 'email_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// --- Validation ---
if (!$nom || !$email || !$message) {
    $_SESSION['erreur_contact'] = "Merci de remplir tous les champs.";
    header('Location: ../contact.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erreur_contact'] = "Adresse email invalide.";
    header('Location: ../contact.php');
    exit;
}

// --- Envoi de l'email ---
$envoye = envoyerEmailContact($nom, $email, $message);

if ($envoye) {
    $_SESSION['succes_contact'] = "Votre message a bien été envoyé. Nous vous répondrons rapidement.";
} else {
    $_SESSION['erreur_contact'] = "Une erreur est survenue lors de l'envoi. Merci de réessayer plus tard.";
}

header('Location: ../contact.php');
exit;
