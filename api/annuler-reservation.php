<?php
/**
 * annuler-reservation.php
 * Permet à un client d'annuler sa propre réservation.
 */
require_once 'config.php';

redirigerSi(!estConnecte(), '../connexion.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../mon-compte.php');
    exit;
}

$reservationId = (int) ($_POST['reservation_id'] ?? 0);
$utilisateurId = $_SESSION['utilisateur_id'];

// On vérifie que la réservation appartient bien à l'utilisateur connecté
$stmt = $pdo->prepare("
    UPDATE reservations
    SET statut = 'annulee'
    WHERE id = :id AND utilisateur_id = :utilisateur_id
");
$stmt->execute([
    ':id' => $reservationId,
    ':utilisateur_id' => $utilisateurId,
]);

header('Location: ../mon-compte.php');
exit;
