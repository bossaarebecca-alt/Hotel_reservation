<?php
/**
 * reservations.php
 * Traite la soumission du formulaire de réservation.
 */
require_once 'config.php';
require_once 'email_helper.php';

// Seules les requêtes POST sont acceptées
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../chambres.php');
    exit;
}

$chambreId = (int) ($_POST['chambre_id'] ?? 0);

// L'utilisateur doit être connecté
if (!estConnecte()) {
    $_SESSION['erreur_reservation'] = "Vous devez être connecté(e) pour réserver.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

$dateArrivee = $_POST['date_arrivee'] ?? '';
$dateDepart = $_POST['date_depart'] ?? '';
$nombrePersonnes = (int) ($_POST['nombre_personnes'] ?? 1);
$utilisateurId = $_SESSION['utilisateur_id'];

// --- Validation des champs ---
if (!$chambreId || !$dateArrivee || !$dateDepart) {
    $_SESSION['erreur_reservation'] = "Merci de remplir toutes les informations de réservation.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

$dArrivee = DateTime::createFromFormat('Y-m-d', $dateArrivee);
$dDepart = DateTime::createFromFormat('Y-m-d', $dateDepart);
$aujourdhui = new DateTime('today');

if (!$dArrivee || !$dDepart || $dArrivee < $aujourdhui) {
    $_SESSION['erreur_reservation'] = "Les dates choisies ne sont pas valides.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

if ($dDepart <= $dArrivee) {
    $_SESSION['erreur_reservation'] = "La date de départ doit être après la date d'arrivée.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

// --- Récupération de la chambre ---
$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = :id AND disponible = 1");
$stmt->execute([':id' => $chambreId]);
$chambre = $stmt->fetch();

if (!$chambre) {
    $_SESSION['erreur_reservation'] = "Cette chambre n'est plus disponible.";
    header("Location: ../chambres.php");
    exit;
}

if ($nombrePersonnes > $chambre['capacite']) {
    $_SESSION['erreur_reservation'] = "Cette chambre ne peut accueillir que " . $chambre['capacite'] . " personne(s) maximum.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

// --- Vérification du chevauchement de dates (anti double-réservation) ---
$stmtCheck = $pdo->prepare("
    SELECT COUNT(*) FROM reservations
    WHERE chambre_id = :chambre_id
    AND statut != 'annulee'
    AND date_arrivee < :date_depart
    AND date_depart > :date_arrivee
");
$stmtCheck->execute([
    ':chambre_id' => $chambreId,
    ':date_arrivee' => $dateArrivee,
    ':date_depart' => $dateDepart,
]);

if ($stmtCheck->fetchColumn() > 0) {
    $_SESSION['erreur_reservation'] = "Cette chambre est déjà réservée sur cette période. Merci de choisir d'autres dates.";
    header("Location: ../chambre-detail.php?id=$chambreId");
    exit;
}

// --- Calcul du prix total ---
$nuits = $dArrivee->diff($dDepart)->days;
$prixTotal = $nuits * $chambre['prix_par_nuit'];

// --- Insertion de la réservation ---
$stmtInsert = $pdo->prepare("
    INSERT INTO reservations (utilisateur_id, chambre_id, date_arrivee, date_depart, nombre_personnes, prix_total, statut)
    VALUES (:utilisateur_id, :chambre_id, :date_arrivee, :date_depart, :nombre_personnes, :prix_total, 'en_attente')
");
$stmtInsert->execute([
    ':utilisateur_id' => $utilisateurId,
    ':chambre_id' => $chambreId,
    ':date_arrivee' => $dateArrivee,
    ':date_depart' => $dateDepart,
    ':nombre_personnes' => $nombrePersonnes,
    ':prix_total' => $prixTotal,
]);

// --- Envoi des emails de confirmation (client + admin) ---
// Un échec d'envoi n'empêche jamais la réservation d'être validée : on l'ignore silencieusement
// (l'erreur est tout de même journalisée par les fonctions d'envoi, voir error_log).
$stmtClient = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
$stmtClient->execute([':id' => $utilisateurId]);
$client = $stmtClient->fetch();

$donneesReservation = [
    'date_arrivee' => $dateArrivee,
    'date_depart' => $dateDepart,
    'prix_total' => $prixTotal,
];

if ($client) {
    envoyerEmailConfirmationClient($donneesReservation, $chambre, $client);
    envoyerEmailNotificationAdmin($donneesReservation, $chambre, $client);
}

header("Location: ../mon-compte.php?succes=1");
exit;
