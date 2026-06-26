<?php
/**
 * maj-statut-reservation.php
 * Permet à l'admin de confirmer ou annuler une réservation.
 */
require_once 'config.php';

redirigerSi(!estConnecte() || !estAdmin(), '../admin/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/gerer-reservations.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$statut = $_POST['statut'] ?? '';

$statutsValides = ['en_attente', 'confirmee', 'annulee'];
if (!$id || !in_array($statut, $statutsValides, true)) {
    header('Location: ../admin/gerer-reservations.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE reservations SET statut = :statut WHERE id = :id");
$stmt->execute([':statut' => $statut, ':id' => $id]);

header('Location: ../admin/gerer-reservations.php');
exit;
